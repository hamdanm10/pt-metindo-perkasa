<?php

declare(strict_types=1);

namespace App\Actions\Products;

use App\Models\Product;
use App\Services\Landing\LandingProcesses;
use App\Services\Products\ProductFileStore;
use App\Services\Products\ProductImageStore;

/**
 * Deletes a product with its translations, shop links, uploaded files (photo, documents, and video), and its place in
 * process steps (the database cascades).
 */
class DeleteProduct
{
    public function __construct(
        private readonly ProductFileStore $files,
        private readonly ProductImageStore $images,
        private readonly LandingProcesses $landing,
    ) {}

    public function execute(Product $product): void
    {
        $paths = array_map(fn (string $kind): ?string => $product->{"{$kind}_path"}, Product::MEDIA);

        $image = $product->image_path;

        $product->delete();

        $this->images->delete($image);

        foreach ($paths as $path) {
            $this->files->delete($path);
        }

        $this->landing->flush();
    }
}
