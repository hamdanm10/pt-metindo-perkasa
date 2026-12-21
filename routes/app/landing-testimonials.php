<?php

declare(strict_types=1);

use App\Livewire\LandingTestimonials\Editor;
use App\Livewire\LandingTestimonials\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('landing-testimonials')->name('landing-testimonials.')->group(function (): void {
    Route::get('/', Index::class)->name('index');
    Route::get('create', Editor::class)->name('create');
    Route::get('{testimonial}/edit', Editor::class)->whereNumber('testimonial')->name('edit');
});
