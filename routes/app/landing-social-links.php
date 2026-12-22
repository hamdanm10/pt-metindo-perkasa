<?php

declare(strict_types=1);

use App\Livewire\LandingSocialLinks\Editor;
use App\Livewire\LandingSocialLinks\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('landing-social-links')->name('landing-social-links.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('create', Editor::class)->name('create');
    Route::get('{link}/edit', Editor::class)->whereNumber('link')->name('edit');
});
