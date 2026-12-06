<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Models\Product;

/**
 * The downloadable documents of a product (brochure, MSDS, TDS, COA), each an uploaded `file` to download or a
 * `link` to open, or null when the admin set none. Shared by the landing product dialog and the purchase pages.
 *
 * @phpstan-type Document array{type: 'file'|'link', url: string}
 */
class ProductDocuments
{
    public function __construct(private readonly ProductFileStore $files) {}

    /**
     * @return array<string, Document|null> keyed by `Product::DOCUMENTS`
     */
    public function of(Product $product): array
    {
        $documents = [];

        foreach (Product::DOCUMENTS as $kind) {
            $path = $product->{"{$kind}_path"};
            $url = $product->{"{$kind}_url"};

            $documents[$kind] = $path !== null
                ? ['type' => 'file', 'url' => $this->files->url($path)]
                : ($url !== null ? ['type' => 'link', 'url' => $url] : null);
        }

        return $documents;
    }
}
