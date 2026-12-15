<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\ProcessCategories\SaveProcessCategory;
use App\Actions\Processes\SaveProcess;
use App\Actions\Products\SaveProduct;
use App\Models\Process;
use App\Models\ProcessCategory;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Loads the ten plating processes of `docs/references/10 PROSES PLATING 2026(2).xlsx` (see ProcessCatalogData):
 * four categories, the products named in the sheet, and every process with its steps, animations and descriptions
 * in the five landing languages. The pictures are sample images from `docs/references`.
 *
 * Every product also gets sample documents (brochure, MSDS, TDS, COA), a sample video, shop links and a price
 * (`ProcessCatalogData::productSample()`).
 *
 * It goes through the same Actions as the dashboard, and it is safe to run again: a category whose address already
 * exists is left as it is, while a product or process whose address already exists is saved again with the sample
 * data (so its steps, documents, video and shop links go back to the sample). Run it with
 * `php artisan db:seed --class=ProcessCatalogSeeder`.
 */
class ProcessCatalogSeeder extends Seeder
{
    public function run(SaveProcessCategory $saveCategory, SaveProduct $saveProduct, SaveProcess $saveProcess): void
    {
        $categories = [];

        foreach (ProcessCatalogData::categories() as $category) {
            $slug = Str::slug($category['name']);
            $categories[$category['name']] = ProcessCategory::query()->where('slug', $slug)->first()
                ?? $saveCategory->execute(null, $category['name'], $slug, true, $category['descriptions'], $this->image($category['image']));
        }

        $products = [];

        foreach (ProcessCatalogData::products() as $key => $product) {
            $slug = Str::slug($product['name']);
            $sample = ProcessCatalogData::productSample($key, $product['name'], $slug);
            $existing = Product::query()->where('slug', $slug)->first();

            $products[$key] = $saveProduct->execute(
                $existing,
                $product['name'],
                $slug,
                ['price' => $sample['price'], 'is_active' => true, 'links' => $sample['links'], 'descriptions' => $product['descriptions']],
                array_map(fn (string $url): array => ['file' => null, 'url' => $url, 'remove' => false], $sample['media']),
                $existing === null ? $this->image('service-chemical-supply.jpg') : null,
            )->id;
        }

        foreach (ProcessCatalogData::processes() as $process) {
            $slug = Str::slug($process['name']);

            $existing = Process::query()->where('slug', $slug)->first();

            $saveProcess->execute(
                $existing,
                $process['name'],
                $slug,
                $categories[$process['category']]->id,
                true,
                $process['descriptions'],
                array_map(fn (array $step): array => $this->step($step, $products), $process['steps']),
            );
        }
    }

    /**
     * @param  array<int, string|list<string>>  $step  `[name, animation, time, temperature, current, rectifier, products]`
     * @param  array<string, int>  $products  product ids by key
     * @return array{name: string, descriptions: array<string, string>, products: list<int>, animation: string}
     */
    private function step(array $step, array $products): array
    {
        $stations = ProcessCatalogData::stations();
        $animation = (string) $step[1];
        $descriptions = [];

        foreach (ProcessCatalogData::LOCALES as $locale) {
            $descriptions[$locale] = trim($stations[$animation][$locale].' '.$this->settings($step, ProcessCatalogData::labels()[$locale]));
        }

        $keys = is_array($step[6] ?? null) ? $step[6] : [];

        return [
            'name' => (string) $step[0],
            'descriptions' => $descriptions,
            'products' => array_values(array_map(fn (string $key): int => $products[$key], $keys)),
            'animation' => $animation,
        ];
    }

    /**
     * The numbers of a step as one line: "Time: 10 min · Temperature: 55–60 °C · Current density: 2 A/dm²".
     *
     * @param  array<int, string|list<string>>  $step
     * @param  array<string, string>  $labels
     */
    private function settings(array $step, array $labels): string
    {
        $parts = [];
        $time = trim((string) ($step[2] ?? ''));
        $temperature = trim((string) ($step[3] ?? ''));
        $current = trim((string) ($step[4] ?? ''));
        $rectifier = trim((string) ($step[5] ?? ''));

        if ($time !== '' && $time !== '-') {
            $unit = ['detik' => 'sec', 'sec' => 'sec', 'jam' => 'hour', 'menit' => 'min', 'min' => 'min'];
            preg_match('/^([\d.\s-]+?)\s*([a-z]+)?$/i', $time, $match);
            $parts[] = $labels['time'].': '.$this->range($match[1] ?? $time).' '.$labels[$unit[strtolower($match[2] ?? 'min')] ?? 'min'];
        }

        if ($temperature !== '') {
            $parts[] = $labels['temp'].': '.($temperature === 'Room' ? $labels['room'] : $this->range($temperature).' °C');
        }

        if ($current !== '') {
            $parts[] = $labels['current'].': '.$current;
        }

        if ($rectifier !== '') {
            $parts[] = $labels['rectifier'].': '.$rectifier;
        }

        return implode(' · ', $parts);
    }

    private function range(string $value): string
    {
        return (string) preg_replace('/\s*[-~]\s*/', '–', trim($value));
    }

    private function image(string $file): UploadedFile
    {
        return new UploadedFile(base_path('docs/references/'.$file), $file, null, null, true);
    }
}
