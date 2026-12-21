<?php

declare(strict_types=1);

use App\Livewire\LandingClients\Editor;
use App\Livewire\LandingClients\Index;
use Illuminate\Support\Facades\Route;

// Clients and partners are two pages with the same components; the `kind` default picks the group.
Route::middleware(['auth', 'role:admin'])->group(function (): void {
    foreach (['client', 'partner'] as $kind) {
        Route::prefix("landing-{$kind}s")->name("landing-{$kind}s.")->group(function () use ($kind): void {
            Route::get('/', Index::class)->name('index')->defaults('kind', $kind);
            Route::get('create', Editor::class)->name('create')->defaults('kind', $kind);
            Route::get('{client}/edit', Editor::class)->whereNumber('client')->name('edit')->defaults('kind', $kind);
        });
    }
});
