<?php

declare(strict_types=1);

namespace App\Livewire\Products;

use App\Actions\Products\SaveProduct;
use App\Livewire\Concerns\HasFormSections;
use App\Livewire\Forms\ProductForm;
use App\Models\Product;
use App\Services\Products\ProductFileStore;
use App\Services\Products\ProductImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class Editor extends Component
{
    use HasFormSections;
    use WithFileUploads {
        _uploadErrored as private failUpload;
    }

    private const MAX_LINKS = 10;

    #[Locked]
    public ?Product $product = null;

    public ProductForm $form;

    public string $activeLocale = 'en';

    public function mount(?Product $product = null): void
    {
        if ($product?->exists) {
            $this->authorize('update', $product);
            $product->load(['translations', 'links']);
            $this->product = $product;
        } else {
            $this->authorize('create', Product::class);
        }

        $this->form->initialize($this->product);
        $this->activeLocale = config()->string('locales.default');
    }

    /**
     * A chosen file is checked as soon as it is picked, so the admin sees a wrong type or size before saving.
     */
    public function updatedForm(mixed $value, string $key): void
    {
        if ($key === 'video' || $key === 'image' || (str_starts_with($key, 'documentFiles.') && in_array(substr($key, 14), Product::DOCUMENTS, true))) {
            $this->form->validateOnly($key);
        }
    }

    /**
     * Livewire calls this when the server refuses a temporary upload, often because the file is larger than PHP
     * accepts. Its own message names the raw property ("form.video"), so a file of the form gets one that says the limit.
     */
    public function _uploadErrored(string $name, ?string $errorsInJson, bool $isMultiple): void
    {
        if (! str_starts_with($name, 'form.')) {
            $this->failUpload($name, $errorsInJson, $isMultiple);

            return;
        }

        $this->dispatch('upload:errored', name: $name)->self();

        throw ValidationException::withMessages([$name => __('products.messages.upload_failed', [
            'size' => (int) floor(UploadedFile::getMaxFilesize() / 1048576),
        ])]);
    }

    public function selectLocale(string $locale): void
    {
        if (in_array($locale, config()->array('locales.landing'), true)) {
            $this->activeLocale = $locale;
        }
    }

    public function addLink(): void
    {
        if (count($this->form->links) < self::MAX_LINKS) {
            $this->form->links[] = ['label' => '', 'url' => '', 'active' => true];
        }
    }

    public function removeLink(int $index): void
    {
        unset($this->form->links[$index]);
        $this->form->links = array_values($this->form->links);
    }

    public function save(SaveProduct $saveProduct): void
    {
        $this->product === null
            ? $this->authorize('create', Product::class)
            : $this->authorize('update', $this->product);

        $this->checkBeforeSaving();

        $saveProduct->execute(
            $this->product,
            $this->form->name,
            $this->form->slug(),
            $this->form->payload(),
            $this->form->media(),
            $this->form->image,
            $this->form->removeImage,
        );

        session()->flash('status', __($this->product === null ? 'products.messages.created' : 'products.messages.updated'));

        $this->redirectRoute('app.products.index');
    }

    protected function sectionCount(): int
    {
        return 5;
    }

    protected function sectionOf(string $key): int
    {
        return match (true) {
            (bool) preg_match('/^form\.descriptions/', $key) => 2,
            (bool) preg_match('/^form\.(document|video)/', $key) => 3,
            (bool) preg_match('/^form\.links/', $key) => 4,
            default => 1,
        };
    }

    protected function checkForm(): void
    {
        $this->form->normalize();
        $this->form->validate();
    }

    protected function revealError(string $key): void
    {
        if (preg_match('/^form\.(?:translations\.([a-z]+)\.|descriptions\.([a-z]+)$)/', $key, $match)) {
            $this->selectLocale($match[2] ?? $match[1]);
        }
    }

    public function render(ProductFileStore $files, ProductImageStore $images): View
    {
        $current = [];

        foreach (Product::MEDIA as $kind) {
            $path = $this->product?->{"{$kind}_path"};
            $current[$kind] = $path === null ? null : $files->url($path);
        }

        $image = $this->product?->image_path;

        return view('livewire.products.editor', ['current' => $current, 'currentImage' => $image === null ? null : $images->url($image)])->layout('components.dashboard.layout', [
            'title' => __($this->product === null ? 'products.create_title' : 'products.edit_title'),
        ]);
    }
}
