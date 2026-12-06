<?php

declare(strict_types=1);

use App\Http\Controllers\Landing\ContactController;
use Illuminate\Support\Facades\Route;

// `landing.contact` stays the name of the list of contacts, which the links across the landing already use.
Route::get('contact', [ContactController::class, 'index'])->name('contact');
Route::get('contact/{slug}', [ContactController::class, 'show'])->name('contact.show');
