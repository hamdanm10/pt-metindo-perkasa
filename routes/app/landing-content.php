<?php

declare(strict_types=1);

use App\Livewire\LandingContent\Editor;
use Illuminate\Support\Facades\Route;

// One page per entry of config/landing_content.php, all with the same component.
Route::middleware(['auth', 'role:admin'])->prefix('landing-content')->name('landing-content.')->group(function (): void {
    foreach (array_keys(config()->array('landing_content.pages')) as $page) {
        Route::get($page, Editor::class)->name($page)->defaults('page', $page);
    }
});
