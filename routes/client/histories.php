<?php

declare(strict_types=1);

use App\Http\Controllers\HistoryFileController;
use App\Livewire\Histories\Index;
use App\Livewire\Histories\Show;
use Illuminate\Support\Facades\Route;

/**
 * The read-only history pages of an account, defined once for the customer and the distributor area.
 * Each area has its own copy of the routes (`customer.histories.*`, `distributor.histories.*`).
 */
return function (string $area): void {
    Route::middleware(['auth', "role:{$area}"])->group(function (): void {
        Route::get('histories', Index::class)->name('histories.index');
        Route::get('histories/{history}', Show::class)->whereNumber('history')->name('histories.show');
        Route::get('history-files/{file}', [HistoryFileController::class, 'show'])->whereNumber('file')->name('history-files.show');
    });
};
