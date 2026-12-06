<?php

declare(strict_types=1);

namespace App\Actions\Products;

use App\Models\Product;
use App\Services\Landing\LandingProcesses;
use App\Services\Products\ProductFileStore;
use App\Services\Products\ProductImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Saves a product with its shop links and language tabs. A language missing from `$descriptions` is removed,
 * and the links are replaced by the given list, in order.
 *
 * Each kind in `$media` (a document or the video) is one of two things: a new `file` replaces the old one with the
 * upload, a `url` replaces it with the link, and `remove` takes it away. With none of them the kind stays as it is,
 * and a kind missing from `$media` is not touched. A new `$image` replaces the photo, and `$removeImage` takes it
 * away. Replaced files are deleted from the disk.
 *
 * @phpstan-type ProductInput array{price: int|null, is_active: bool, show_shop_links: bool, links: list<array{label: string, url: string}>, descriptions: array<string, string>}
 * @phpstan-type MediaChange array{file: UploadedFile|null, url: string|null, remove: bool}
 */
class SaveProduct
{
    public function __construct(
        private readonly ProductFileStore $files,
        private readonly ProductImageStore $images,
        private readonly LandingProcesses $landing,
    ) {}

    /**
     * @param  ProductInput  $data
     * @param  array<string, MediaChange>  $media  keyed by kind, one of `Product::MEDIA`
     */
    public function execute(?Product $product, string $name, string $slug, array $data, array $media = [], ?UploadedFile $image = null, bool $removeImage = false): Product
    {
        $media = array_intersect_key($media, array_flip(Product::MEDIA));

        $stored = $this->storeUploads($media);
        $newImage = $image === null ? null : $this->images->store($image);
        $oldImage = $product?->image_path;

        $old = [];

        $saved = DB::transaction(function () use ($product, $name, $slug, $data, $media, $stored, $newImage, $removeImage, &$old): Product {
            $product ??= new Product;

            $product->fill([
                'name' => $name,
                'slug' => $slug,
                'price' => $data['price'],
                'is_active' => $data['is_active'],
                'show_shop_links' => $data['show_shop_links'],
            ]);

            if ($newImage !== null || $removeImage) {
                $product->image_path = $newImage;
            }

            foreach ($media as $kind => $change) {
                if ($stored[$kind] === null && $change['url'] === null && ! $change['remove']) {
                    continue;
                }

                $old[] = $product->{"{$kind}_path"};
                $product->{"{$kind}_path"} = $stored[$kind];
                $product->{"{$kind}_url"} = $stored[$kind] === null ? $change['url'] : null;
            }

            $product->save();

            $product->translations()->whereNotIn('locale', array_keys($data['descriptions']))->delete();

            foreach ($data['descriptions'] as $locale => $description) {
                $product->translations()->updateOrCreate(['locale' => $locale], ['description' => $description]);
            }

            $product->links()->delete();

            foreach ($data['links'] as $position => $link) {
                $product->links()->create(['label' => $link['label'], 'url' => $link['url'], 'position' => $position]);
            }

            return $product;
        });

        foreach ($old as $path) {
            $this->files->delete($path);
        }

        if ($newImage !== null || $removeImage) {
            $this->images->delete($oldImage);
        }

        $this->landing->flush();

        return $saved;
    }

    /**
     * Writes the uploaded files and gives the stored path of each kind, or null for a kind without an upload.
     *
     * @param  array<string, MediaChange>  $media
     * @return array<string, string|null>
     */
    private function storeUploads(array $media): array
    {
        $stored = [];

        foreach ($media as $kind => $change) {
            $stored[$kind] = $change['file'] === null ? null : $this->files->store($change['file'], $kind);
        }

        return $stored;
    }
}
