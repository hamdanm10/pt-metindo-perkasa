<?php

declare(strict_types=1);

use App\Http\Controllers\HistoryFileController;
use App\Livewire\Histories\Editor;
use App\Livewire\Histories\Index;
use App\Livewire\Histories\Show;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,staff'])->group(function (): void {
    // Customers' and distributors' histories are on separate pages that share the same components; the `kind` default picks the account role.
    foreach (['customer', 'distributor'] as $kind) {
        Route::prefix("{$kind}-histories")->name("{$kind}-histories.")->group(function () use ($kind): void {
            Route::get('/', Index::class)->name('index')->defaults('kind', $kind);
            Route::get('create', Editor::class)->name('create')->defaults('kind', $kind);
            Route::get('{history}', Show::class)->whereNumber('history')->name('show')->defaults('kind', $kind);
            Route::get('{history}/edit', Editor::class)->whereNumber('history')->name('edit')->defaults('kind', $kind);
        });
    }

    Route::get('history-files/{file}', [HistoryFileController::class, 'show'])->whereNumber('file')->name('history-files.show');
});
