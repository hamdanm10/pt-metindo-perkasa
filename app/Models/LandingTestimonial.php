<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingTestimonials;
use Illuminate\Database\Eloquent\Model;

/**
 * A testimonial beside the clients or the partners slide (`kind`). `quotes` and `roles` are per landing language
 * (locale => text, only the languages the admin filled in). Any change clears the cached list the landing reads.
 *
 * @property array<string, string> $quotes
 * @property array<string, string>|null $roles
 */
class LandingTestimonial extends Model
{
    protected $fillable = ['kind', 'name', 'quotes', 'roles', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['quotes' => 'array', 'roles' => 'array', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingTestimonials::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }
}
