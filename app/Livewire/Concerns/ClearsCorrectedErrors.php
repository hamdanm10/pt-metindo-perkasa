<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

/**
 * A corrected field loses its message at once. Upload fields are left alone: their messages come from
 * checking the file that was just chosen.
 */
trait ClearsCorrectedErrors
{
    public function updatedClearsCorrectedErrors(string $property): void
    {
        if (! preg_match('/^(uploads|form\.(image|video|thumbnail|documentFiles|images|files|logo|uploads))(\.|$)/', $property)) {
            $this->resetErrorBag($property);
        }
    }
}
