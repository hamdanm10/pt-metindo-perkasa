<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\ProcessCategory;
use App\Models\Product as ProductModel;
use App\Services\ProcessCategories\ProcessCategoryImageStore;
use App\Services\Processes\ProcessVideoLink;
use App\Services\Processes\ProcessVideoStore;
use App\Services\Products\ProductFileStore;
use App\Services\Products\ProductImageStore;
use Illuminate\Support\Facades\Cache;

/**
 * The process catalog of the landing as the admin set it in the dashboard: active categories, their active
 * processes, the steps of each, and the active products of each step, all in the admin's order. A text without
 * its own translation shows the English one, and stays null when there is none. Cached per language and cleared
 * whenever the admin saves or moves a category, process, or product. The video of a process is a player address
 * (`embed`, YouTube or Vimeo) or a video file the page plays itself (`file`, uploaded or linked). A product has
 * the same kind of video, and four documents (brochure, MSDS, TDS, COA), each an uploaded `file` to download or a
 * `link` to open, or null when the admin set none. A product with its shop links turned off (`shops` false) sends
 * no links, and the dialog hides the E-commerce part.
 *
 * @phpstan-type Document array{type: 'file'|'link', url: string}
 * @phpstan-type Product array{slug: string, name: string, description: string|null, image: string|null, documents: array<string, Document|null>, video: Video|null, price: string|null, shops: bool, links: list<array{label: string, url: string}>}
 * @phpstan-type Step array{name: string, animation: string|null, description: string|null, products: list<Product>}
 * @phpstan-type Video array{type: 'embed'|'file', src: string}
 * @phpstan-type Process array{slug: string, name: string, description: string|null, video: Video|null, steps: list<Step>}
 * @phpstan-type Category array{slug: string, name: string, description: string|null, image: string|null, processes: list<Process>}
 */
class LandingProcesses
{
    public function __construct(
        private readonly ProductFileStore $productFiles,
        private readonly ProductImageStore $productImages,
        private readonly ProcessCategoryImageStore $images,
        private readonly ProcessVideoStore $videos,
        private readonly ProcessVideoLink $videoLinks,
    ) {}

    /**
     * @return list<Category>
     */
    public function all(string $locale): array
    {
        /** @var list<Category> $categories */
        $categories = Cache::rememberForever($this->key($locale), fn (): array => $this->load($locale));

        return $categories;
    }

    public function flush(): void
    {
        foreach (config()->array('locales.landing') as $locale) {
            Cache::forget($this->key($locale));
        }
    }

    /**
     * The version changes whenever the cached shape changes, so a catalog cached by an older release is never read.
     */
    private const CACHE_VERSION = 5;

    private function key(string $locale): string
    {
        return 'landing.processes.v'.self::CACHE_VERSION.".{$locale}";
    }

    /**
     * @return list<Category>
     */
    private function load(string $locale): array
    {
        $default = config()->string('locales.default');
        $languages = array_values(array_unique([$locale, $default]));
        $translations = fn ($query) => $query->whereIn('locale', $languages);

        $categories = ProcessCategory::query()
            ->with([
                'translations' => $translations,
                'processes' => fn ($query) => $query->where('is_active', true)->orderBy('position')->orderBy('id'),
                'processes.translations' => $translations,
                'processes.steps.translations' => $translations,
                'processes.steps.products' => fn ($query) => $query->where('products.is_active', true),
                'processes.steps.products.translations' => $translations,
                'processes.steps.products.links',
            ])
            ->where('is_active', true)
            ->whereNotNull('slug')
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $result = [];

        foreach ($categories as $category) {
            $processes = [];

            foreach ($category->processes as $process) {
                $steps = [];

                foreach ($process->steps as $step) {
                    $products = [];

                    foreach ($step->products as $product) {
                        $links = [];

                        foreach ($product->links as $link) {
                            $links[] = ['label' => $link->label, 'url' => $link->url];
                        }

                        $products[] = [
                            'slug' => $product->slug,
                            'name' => $product->name,
                            'description' => $this->text($product->translations->pluck('description', 'locale')->all(), $locale, $default),
                            'image' => $product->image_path === null ? null : $this->productImages->url($product->image_path),
                            'documents' => $this->documents($product),
                            'video' => $this->video($this->productFile($product->video_path), $product->video_url),
                            'price' => $product->price === null ? null : 'Rp '.number_format($product->price, 0, ',', '.'),
                            'shops' => $product->show_shop_links,
                            'links' => $product->show_shop_links ? $links : [],
                        ];
                    }

                    $steps[] = [
                        'name' => $step->name,
                        'animation' => $step->animation?->value,
                        'description' => $this->text($step->translations->pluck('description', 'locale')->all(), $locale, $default),
                        'products' => $products,
                    ];
                }

                $processes[] = [
                    'slug' => $process->slug,
                    'name' => $process->name,
                    'description' => $this->text($process->translations->pluck('description', 'locale')->all(), $locale, $default),
                    'video' => $this->video($process->video_path === null ? null : $this->videos->url($process->video_path), $process->video_url),
                    'steps' => $steps,
                ];
            }

            $result[] = [
                'slug' => (string) $category->slug,
                'name' => $category->name,
                'description' => $this->text($category->translations->pluck('description', 'locale')->all(), $locale, $default),
                'image' => $category->image_path === null ? null : $this->images->url($category->image_path),
                'processes' => $processes,
            ];
        }

        return $result;
    }

    /**
     * @return array<string, Document|null>
     */
    private function documents(ProductModel $product): array
    {
        $documents = [];

        foreach (ProductModel::DOCUMENTS as $kind) {
            $path = $product->{"{$kind}_path"};
            $url = $product->{"{$kind}_url"};

            $documents[$kind] = $path !== null
                ? ['type' => 'file', 'url' => $this->productFiles->url($path)]
                : ($url !== null ? ['type' => 'link', 'url' => $url] : null);
        }

        return $documents;
    }

    private function productFile(?string $path): ?string
    {
        return $path === null ? null : $this->productFiles->url($path);
    }

    /**
     * The video from the address of an uploaded file, else from a link.
     *
     * @return Video|null
     */
    private function video(?string $fileUrl, ?string $url): ?array
    {
        if ($fileUrl !== null) {
            return ['type' => 'file', 'src' => $fileUrl];
        }

        if ($url === null) {
            return null;
        }

        $embed = $this->videoLinks->embedUrl($url);

        if ($embed !== null) {
            return ['type' => 'embed', 'src' => $embed];
        }

        return $this->videoLinks->isVideoFile($url) ? ['type' => 'file', 'src' => $url] : null;
    }

    /**
     * The description in the language, else in the default language, else null.
     *
     * @param  array<string, string|null>  $byLocale  the descriptions keyed by language
     */
    private function text(array $byLocale, string $locale, string $default): ?string
    {
        foreach ([$locale, $default] as $code) {
            $description = $byLocale[$code] ?? null;

            if (is_string($description) && trim($description) !== '') {
                return $description;
            }
        }

        return null;
    }
}
