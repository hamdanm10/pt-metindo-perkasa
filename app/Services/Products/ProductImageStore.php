<?php

declare(strict_types=1);

namespace App\Services\Products;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

/**
 * Stores the one photo of a product: re-encoded to WebP under a random name, scaled down to fit 1200 px
 * with its own proportions, so the uploaded file's name and metadata never reach the public disk.
 */
class ProductImageStore
{
    public const DISK = 'public';

    private const MAX_SIDE = 1200;

    public function store(UploadedFile $file): string
    {
        $encoded = (new ImageManager(new Driver))
            ->decodePath($file->getRealPath())
            ->scaleDown(self::MAX_SIDE, self::MAX_SIDE)
            ->encodeUsingFormat(Format::WEBP, quality: 82);

        $path = 'products/images/'.Str::random(40).'.webp';

        Storage::disk(self::DISK)->put($path, (string) $encoded);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public function url(string $path): string
    {
        return Storage::disk(self::DISK)->url($path);
    }
}
