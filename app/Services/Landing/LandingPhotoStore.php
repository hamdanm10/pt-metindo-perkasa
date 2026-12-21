<?php

declare(strict_types=1);

namespace App\Services\Landing;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

/**
 * Stores a photo of the landing pages (team photos, the intro video cover, the About photos): re-encoded to WebP under a random
 * name and scaled down to fit 1920 px with its own proportions, so the uploaded file's name and metadata never reach the public disk.
 */
class LandingPhotoStore
{
    public const DISK = 'public';

    private const MAX_SIDE = 1920;

    public function store(UploadedFile $file): string
    {
        $encoded = (new ImageManager(new Driver))
            ->decodePath($file->getRealPath())
            ->scaleDown(self::MAX_SIDE, self::MAX_SIDE)
            ->encodeUsingFormat(Format::WEBP, quality: 82);

        $path = 'landing/photos/'.Str::random(40).'.webp';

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
