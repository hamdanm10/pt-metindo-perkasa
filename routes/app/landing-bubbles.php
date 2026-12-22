<?php

declare(strict_types=1);

use App\Livewire\LandingBubbles\Editor;
use App\Livewire\LandingBubbles\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('landing-bubbles')->name('landing-bubbles.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('create', Editor::class)->name('create');
    Route::get('{bubble}/edit', Editor::class)->whereNumber('bubble')->name('edit');
});
