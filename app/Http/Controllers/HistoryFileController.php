<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\HistoryFile;
use App\Services\Histories\HistoryFileStore;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Sends a file of a history record from the private disk as a download, to the signed-in roles allowed to read the record.
 */
class HistoryFileController extends Controller
{
    public function show(HistoryFile $file): StreamedResponse
    {
        abort_unless(Gate::allows('view', $file->history), 404);

        return Storage::disk(HistoryFileStore::DISK)->download($file->path, $file->name, [
            'Content-Type' => $file->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
