<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\Product;
use App\Services\Processes\ProcessVideoLink;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

/**
 * The product form: shared fields, the shop links, and one description per landing language. A language
 * is only saved when it has text, and English is required because it is the fallback for the others.
 *
 * Each document (brochure, MSDS, TDS, COA) and the video is optional and is either an uploaded file or a link,
 * chosen with its source (`file`, `url`, or empty for none).
 */
class ProductForm extends Form
{
    private const MAX_LINKS = 10;

    /** The largest photo upload, in kilobytes (2 MB). */
    public const MAX_IMAGE_KB = 2048;

    /** The largest document upload, in kilobytes (5 MB). */
    public const MAX_DOCUMENT_KB = 5120;

    /** The largest video upload, in kilobytes (50 MB). */
    public const MAX_VIDEO_KB = 51200;

    public ?Product $product = null;

    public string $name = '';

    public bool $isActive = true;

    public string $price = '';

    /** Show "Request to admin" in place of the price, which stays saved. */
    public bool $priceRequest = false;

    public ?TemporaryUploadedFile $image = null;

    public bool $removeImage = false;

    /** @var array<string, string> where each document comes from: `file`, `url`, or empty for none */
    public array $documentSources = [];

    /** @var array<string, bool> show "Request to admin" in place of the document, which stays saved */
    public array $documentRequests = [];

    /** @var array<string, string> */
    public array $documentUrls = [];

    /** @var array<string, TemporaryUploadedFile|null> */
    public array $documentFiles = [];

    public string $videoSource = '';

    public ?TemporaryUploadedFile $video = null;

    public string $videoUrl = '';

    /** @var array<int, array{label: string, url: string, active: bool}> */
    public array $links = [];

    /** @var array<string, string> */
    public array $descriptions = [];

    public function initialize(?Product $product): void
    {
        $this->product = $product;
        $this->name = $product->name ?? '';
        $this->isActive = $product->is_active ?? true;
        $this->price = $product?->price === null ? '' : (string) $product->price;
        $this->priceRequest = $product->price_request ?? false;
        $this->image = null;
        $this->removeImage = false;
        $this->documentSources = [];
        $this->documentRequests = [];
        $this->documentUrls = [];
        $this->documentFiles = [];

        foreach (Product::DOCUMENTS as $kind) {
            $this->documentSources[$kind] = $this->sourceOf($product, $kind);
            $this->documentUrls[$kind] = $product->{"{$kind}_url"} ?? '';
            $this->documentRequests[$kind] = $product->{"{$kind}_request"} ?? false;
            $this->documentFiles[$kind] = null;
        }

        $this->videoSource = $this->sourceOf($product, 'video');
        $this->video = null;
        $this->videoUrl = $product->video_url ?? '';
        $this->links = $product === null
            ? []
            : $product->links->map(fn ($link): array => ['label' => $link->label, 'url' => $link->url, 'active' => $link->is_active])->values()->all();
        $this->descriptions = [];

        foreach (config()->array('locales.landing') as $locale) {
            $this->descriptions[$locale] = $product?->translations->firstWhere('locale', $locale)->description ?? '';
        }
    }

    private function sourceOf(?Product $product, string $kind): string
    {
        return $product?->{"{$kind}_path"} !== null ? 'file' : ($product?->{"{$kind}_url"} !== null ? 'url' : '');
    }

    /**
     * Languages the admin has written, in landing order.
     *
     * @return list<string>
     */
    public function activeLocales(): array
    {
        return array_values(array_filter(
            array_keys($this->descriptions),
            fn (string $locale): bool => trim($this->descriptions[$locale]) !== '',
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $default = config()->string('locales.default');

        $rules = [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('products', 'name')->ignore($this->product?->id),
                function (string $attribute, mixed $value, Closure $fail): void {
                    $slug = $this->slug();

                    if ($slug === '' || $this->slugTaken($slug)) {
                        $fail(__('products.messages.name_unusable'));
                    }
                },
            ],
            'isActive' => ['boolean'],
            'price' => ['nullable', 'integer', 'min:0', 'max:9999999999'],
            'priceRequest' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_IMAGE_KB],
            'removeImage' => ['boolean'],
            'links' => ['array', 'max:'.self::MAX_LINKS],
            'links.*.label' => ['required', 'string', 'max:100'],
            'links.*.url' => ['required', 'string', 'max:2048', 'url:https'],
            'links.*.active' => ['boolean'],
            'descriptions' => [function (string $attribute, mixed $value, Closure $fail) use ($default): void {
                if (! in_array($default, $this->activeLocales(), true)) {
                    $fail(__('products.messages.default_language_required', ['language' => config()->string("locales.locales.{$default}.name")]));
                }
            }],
        ];

        foreach (Product::DOCUMENTS as $kind) {
            $rules["documentSources.{$kind}"] = ['nullable', Rule::in(['file', 'url'])];
            $rules["documentRequests.{$kind}"] = ['boolean'];
            $rules["documentFiles.{$kind}"] = [
                Rule::excludeIf(($this->documentSources[$kind] ?? '') !== 'file'),
                Rule::requiredIf($this->product?->{"{$kind}_path"} === null),
                'nullable', 'file', 'mimes:pdf', 'max:'.self::MAX_DOCUMENT_KB,
            ];
            $rules["documentUrls.{$kind}"] = [
                Rule::excludeIf(($this->documentSources[$kind] ?? '') !== 'url'),
                'required', 'string', 'max:2048', 'url:https',
            ];
        }

        $rules['videoSource'] = ['nullable', Rule::in(['file', 'url'])];
        $rules['video'] = [
            Rule::excludeIf($this->videoSource !== 'file'),
            Rule::requiredIf($this->product?->video_path === null),
            'nullable', 'file', 'mimes:mp4,webm', 'max:'.self::MAX_VIDEO_KB,
        ];
        $rules['videoUrl'] = [
            Rule::excludeIf($this->videoSource !== 'url'),
            'required', 'string', 'max:2048', 'url:https',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (is_string($value) && ! app(ProcessVideoLink::class)->isPlayable($value)) {
                    $fail(__('products.messages.video_url_unplayable'));
                }
            },
        ];

        foreach ($this->activeLocales() as $locale) {
            $rules["descriptions.{$locale}"] = ['string', 'max:2000'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        $attributes = [
            'name' => __('products.fields.name'),
            'isActive' => __('products.fields.active'),
            'price' => __('products.fields.price'),
            'priceRequest' => __('products.fields.request'),
            'image' => __('products.fields.image'),
            'videoSource' => __('products.fields.video'),
            'video' => __('products.fields.video_file'),
            'videoUrl' => __('products.fields.video_url'),
            'links' => __('products.fields.links'),
            'links.*.label' => __('products.fields.link_label'),
            'links.*.url' => __('products.fields.link_url'),
            'links.*.active' => __('products.fields.link_active'),
            'descriptions' => __('products.fields.languages'),
        ];

        foreach (Product::DOCUMENTS as $kind) {
            $attributes["documentSources.{$kind}"] = __("products.documents.{$kind}");
            $attributes["documentRequests.{$kind}"] = __('products.fields.request');
            $attributes["documentFiles.{$kind}"] = __("products.documents.{$kind}");
            $attributes["documentUrls.{$kind}"] = __("products.documents.{$kind}");
        }

        foreach (array_keys($this->descriptions) as $locale) {
            $attributes["descriptions.{$locale}"] = __('products.fields.description').' ('.config()->string("locales.locales.{$locale}.name").')';
        }

        return $attributes;
    }

    /**
     * Trims every text and drops link rows the admin left completely empty.
     */
    public function normalize(): void
    {
        $this->name = trim($this->name);
        $this->videoUrl = trim($this->videoUrl);
        $this->documentUrls = array_map('trim', $this->documentUrls);
        $this->price = trim($this->price);

        foreach ($this->descriptions as $locale => $text) {
            $this->descriptions[$locale] = trim($text);
        }

        $this->links = array_values(array_filter(
            array_map(fn (array $link): array => ['label' => trim($link['label']), 'url' => trim($link['url']), 'active' => (bool) $link['active']], $this->links),
            fn (array $link): bool => $link['label'] !== '' || $link['url'] !== '',
        ));
    }

    /**
     * The address comes from the name when the product is created. An existing address is kept so
     * links already shared keep working.
     */
    public function slug(): string
    {
        $current = $this->product?->slug;

        return $current !== null && $current !== '' ? $current : Str::slug($this->name);
    }

    private function slugTaken(string $slug): bool
    {
        return Product::query()
            ->where('slug', $slug)
            ->when($this->product !== null, fn ($query) => $query->whereKeyNot($this->product?->id))
            ->exists();
    }

    /**
     * @return array{price: int|null, price_request: bool, is_active: bool, links: list<array{label: string, url: string, is_active: bool}>, descriptions: array<string, string>}
     */
    public function payload(): array
    {
        $descriptions = [];

        foreach ($this->activeLocales() as $locale) {
            $descriptions[$locale] = $this->descriptions[$locale];
        }

        return [
            'price' => $this->price !== '' ? (int) $this->price : null,
            'price_request' => $this->priceRequest,
            'is_active' => $this->isActive,
            'links' => array_map(fn (array $link): array => ['label' => $link['label'], 'url' => $link['url'], 'is_active' => $link['active']], array_values($this->links)),
            'descriptions' => $descriptions,
        ];
    }

    /**
     * What to do with each document and the video: a new upload, a link, or taking it away. A source that
     * stays on `file` with no new upload keeps the file the product already has.
     *
     * @return array<string, array{file: TemporaryUploadedFile|null, url: string|null, remove: bool, request?: bool}>
     */
    public function media(): array
    {
        $media = [];

        foreach (Product::DOCUMENTS as $kind) {
            $source = $this->documentSources[$kind] ?? '';

            $media[$kind] = [
                'file' => $source === 'file' ? ($this->documentFiles[$kind] ?? null) : null,
                'url' => $source === 'url' ? ($this->documentUrls[$kind] ?? '') : null,
                'remove' => $source === '',
                'request' => (bool) ($this->documentRequests[$kind] ?? false),
            ];
        }

        $media['video'] = [
            'file' => $this->videoSource === 'file' ? $this->video : null,
            'url' => $this->videoSource === 'url' ? $this->videoUrl : null,
            'remove' => $this->videoSource === '',
        ];

        return $media;
    }
}
