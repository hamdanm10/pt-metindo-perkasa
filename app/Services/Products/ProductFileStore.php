<?php

declare(strict_types=1);

namespace App\Services\Products;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores the files of a product on the public disk under a random name, so the uploaded file's own name never
 * reaches it: a PDF document (`brochure`, `msds`, `tds`, `coa`) or the `video` (MP4 or WebM). Files are streamed,
 * not read into memory.
 */
class ProductFileStore
{
    public const DISK = 'public';

    public function store(UploadedFile $file, string $kind): string
    {
        $extension = $kind === 'video' ? ($file->guessExtension() === 'webm' ? 'webm' : 'mp4') : 'pdf';
        $name = Str::random(40).'.'.$extension;

        Storage::disk(self::DISK)->putFileAs("products/{$kind}", $file, $name);

        return "products/{$kind}/{$name}";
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
