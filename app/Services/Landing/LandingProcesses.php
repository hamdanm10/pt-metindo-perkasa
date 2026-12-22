<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\ProcessCategory;
use App\Services\ProcessCategories\ProcessCategoryImageStore;
use App\Services\Processes\ProcessVideoLink;
use App\Services\Processes\ProcessVideoStore;
use App\Services\Processes\StepAnimationDescriptions;
use App\Services\Products\ProductDocuments;
use App\Services\Products\ProductFileStore;
use App\Services\Products\ProductImageStore;
use Illuminate\Support\Facades\Cache;

/**
 * The process catalog of the landing as the admin set it in the dashboard: active categories, their active
 * processes, the steps of each, and the active products of each step, all in the admin's order. A text without
 * its own translation shows the English one, and stays null when there is none. Cached per language and cleared
 * whenever the admin saves or moves a category, process, or product. The video of a process is a player address
 * (`embed`, YouTube or Vimeo) or a video file the page plays itself (`file`, uploaded or linked). A product has
 * the same kind of video, and four documents (brochure, MSDS, TDS, COA), each an uploaded `file` to download, a
 * `link` to open, or a `request` ("Request to admin", no address) when the admin turned it on, or null when the admin set none.
 * The price is null (also "Request to admin") when it is empty or the admin turned the request on. Only the shop links the admin left on are sent, and the
 * dialog hides the E-commerce part when there are none.
 *
 * @phpstan-type Document array{type: 'file'|'link'|'request', url: string}
 * @phpstan-type Product array{slug: string, name: string, description: string|null, image: string|null, documents: array<string, Document|null>, video: Video|null, price: string|null, links: list<array{label: string, url: string}>}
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
        private readonly ProductDocuments $documents,
        private readonly ProcessCategoryImageStore $images,
        private readonly ProcessVideoStore $videos,
        private readonly ProcessVideoLink $videoLinks,
        private readonly StepAnimationDescriptions $animationTexts,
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
    private const CACHE_VERSION = 7;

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
        $animationTexts = $this->animationTexts->forLocale($locale);

        foreach ($categories as $category) {
            $processes = [];

            foreach ($category->processes as $process) {
                $steps = [];

                foreach ($process->steps as $step) {
                    $products = [];

                    foreach ($step->products as $product) {
                        $links = [];

                        foreach ($product->links->where('is_active', true) as $link) {
                            $links[] = ['label' => $link->label, 'url' => $link->url];
                        }

                        $products[] = [
                            'slug' => $product->slug,
                            'name' => $product->name,
                            'description' => $this->text($product->translations->pluck('description', 'locale')->all(), $locale, $default),
                            'image' => $product->image_path === null ? null : $this->productImages->url($product->image_path),
                            'documents' => $this->documents->of($product),
                            'video' => $this->video($this->productFile($product->video_path), $product->video_url),
                            'price' => $product->price === null || $product->price_request ? null : 'Rp '.number_format($product->price, 0, ',', '.'),
                            'links' => $links,
                        ];
                    }

                    $steps[] = [
                        'name' => $step->name,
                        'animation' => $step->animation?->value,
                        'description' => $this->text($step->translations->pluck('description', 'locale')->all(), $locale, $default) ?? ($step->animation === null ? null : ($animationTexts[$step->animation->value] ?? null)),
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
