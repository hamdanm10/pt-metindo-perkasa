<?php

declare(strict_types=1);

use App\Livewire\LandingMarketplaces\Editor;
use App\Livewire\LandingMarketplaces\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('landing-marketplaces')->name('landing-marketplaces.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('create', Editor::class)->name('create');
    Route::get('{store}/edit', Editor::class)->whereNumber('store')->name('edit');
});
