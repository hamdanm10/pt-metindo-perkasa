<?php

declare(strict_types=1);

/*
 * Only the settings that differ from Livewire's own. Livewire merges this file one level deep, so the
 * temporary upload block is given in full.
 */
return [
    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK'),
        // Process videos are up to 50 MB (each form still checks its own type and size).
        'rules' => ['required', 'file', 'max:51200'],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        // A 50 MB video on a slow connection takes longer than Livewire's default 5 minutes.
        'max_upload_time' => 15,
        'cleanup' => true,
    ],
];
