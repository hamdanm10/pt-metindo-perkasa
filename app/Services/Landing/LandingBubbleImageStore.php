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
 * Stores the small picture of a speech bubble under a random name, so the uploaded file's name and metadata never reach the public
 * disk. A JPG, PNG, or WebP is re-encoded to WebP (keeping transparency) and scaled down to fit 128 px; an SVG is cleaned by
 * `SvgSanitizer` and kept as SVG.
 */
class LandingBubbleImageStore
{
    public const DISK = 'public';

    private const MAX_SIDE = 128;

    public function __construct(private readonly SvgSanitizer $svg) {}

    /**
     * Whether the file is an SVG (by what is inside it, not by its name).
     */
    public function isSvg(UploadedFile $file): bool
    {
        return $file->getMimeType() === 'image/svg+xml';
    }

    /**
     * Whether the file can be stored: a raster image the server can read, or an SVG that survives cleaning.
     */
    public function accepts(UploadedFile $file): bool
    {
        return $this->isSvg($file) ? $this->svg->sanitize((string) file_get_contents($file->getRealPath())) !== null : true;
    }

    public function store(UploadedFile $file): string
    {
        if ($this->isSvg($file)) {
            $clean = $this->svg->sanitize((string) file_get_contents($file->getRealPath()));

            if ($clean === null) {
                throw new \InvalidArgumentException('The file is not a safe SVG.');
            }

            $path = 'landing/bubbles/'.Str::random(40).'.svg';
            Storage::disk(self::DISK)->put($path, $clean);

            return $path;
        }

        $encoded = (new ImageManager(new Driver))
            ->decodePath($file->getRealPath())
            ->scaleDown(self::MAX_SIDE, self::MAX_SIDE)
            ->encodeUsingFormat(Format::WEBP, quality: 88);

        $path = 'landing/bubbles/'.Str::random(40).'.webp';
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
