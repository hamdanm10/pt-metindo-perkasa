<?php

declare(strict_types=1);

use App\Livewire\ProcessAnimations\Editor;
use App\Livewire\ProcessAnimations\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('process-animations')->name('process-animations.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('{animation}/edit', Editor::class)->where('animation', '[a-z_]+')->name('edit');
});
