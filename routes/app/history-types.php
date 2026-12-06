<?php

declare(strict_types=1);

use App\Livewire\HistoryTypes\Editor;
use App\Livewire\HistoryTypes\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('history-types')->name('history-types.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('create', Editor::class)->name('create');
    Route::get('{type}/edit', Editor::class)->whereNumber('type')->name('edit');
});
