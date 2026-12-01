<?php

declare(strict_types=1);

namespace App\Services\Processes;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores the uploaded video of a process (MP4 or WebM) under a random name on the public disk, so the
 * uploaded file's own name never reaches it. The file is streamed, not read into memory.
 */
class ProcessVideoStore
{
    public const DISK = 'public';

    public function store(UploadedFile $file): string
    {
        $extension = $file->guessExtension() === 'webm' ? 'webm' : 'mp4';
        $name = Str::random(40).'.'.$extension;

        Storage::disk(self::DISK)->putFileAs('processes/videos', $file, $name);

        return 'processes/videos/'.$name;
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
