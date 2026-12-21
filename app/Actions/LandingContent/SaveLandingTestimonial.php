<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingTestimonial;

/**
 * Saves a testimonial. A new one goes last in the admin's order of its kind and starts active.
 */
class SaveLandingTestimonial
{
    /**
     * @param  array<string, string>  $quotes  The quote per language; blank ones are dropped.
     * @param  array<string, string>  $roles  The job title per language; blank ones are dropped.
     */
    public function execute(?LandingTestimonial $testimonial, string $kind, string $name, array $quotes, array $roles): LandingTestimonial
    {
        if ($testimonial === null) {
            $last = LandingTestimonial::query()->where('kind', $kind)->max('position');
            $testimonial = new LandingTestimonial(['position' => is_numeric($last) ? (int) $last + 1 : 0, 'is_active' => true]);
        }

        $testimonial->fill([
            'kind' => $kind,
            'name' => $name,
            'quotes' => array_filter($quotes, fn (string $text): bool => $text !== ''),
            'roles' => array_filter($roles, fn (string $text): bool => $text !== '') ?: null,
        ])->save();

        return $testimonial;
    }
}
