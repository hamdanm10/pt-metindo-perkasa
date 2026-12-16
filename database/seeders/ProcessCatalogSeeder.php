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
 * Loads the sample process catalog (see ProcessCatalogData): categories, products, processes and their steps, in the
 * five landing languages.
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
            $sample = ProcessCatalogData::productSample($key, $product['brand'], $product['name'], $slug);
            $existing = Product::query()->where('slug', $slug)->first();

            $products[$key] = $saveProduct->execute(
                $existing,
                $product['name'],
                $slug,
                ['price' => $sample['price'], 'is_active' => true, 'links' => $sample['links'], 'descriptions' => $product['descriptions']],
                array_map(fn (string $url): array => ['file' => null, 'url' => $url, 'remove' => false], $sample['media']),
                $existing === null ? $this->image($product['image']) : null,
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
     * @param  array{0: string, 1: string, 2: list<string>, 3?: array<string, string>}  $step
     * @param  array<string, int>  $products  product ids by key
     * @return array{name: string, descriptions: array<string, string>, products: list<int>, animation: string}
     */
    private function step(array $step, array $products): array
    {
        return [
            'name' => $step[0],
            'descriptions' => $step[3] ?? ProcessCatalogData::stations()[$step[1]],
            'products' => array_map(fn (string $key): int => $products[$key], $step[2]),
            'animation' => $step[1],
        ];
    }

    private function image(string $file): UploadedFile
    {
        return new UploadedFile(database_path('seeders/images/'.$file), $file, null, null, true);
    }
}
