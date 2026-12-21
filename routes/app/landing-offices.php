<?php

declare(strict_types=1);

use App\Livewire\LandingOffices\Editor;
use App\Livewire\LandingOffices\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('landing-offices')->name('landing-offices.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('create', Editor::class)->name('create');
    Route::get('{office}/edit', Editor::class)->whereNumber('office')->name('edit');
});
