<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingOffices;
use Illuminate\Database\Eloquent\Model;

/**
 * An office of the group on the landing maps and in the footer. `city` is the label on the pin, `name` the company, and
 * `descriptions` the line under the name per landing language (locale => text, only the languages the admin filled in).
 * Any change clears the cached list the landing reads.
 *
 * @property array<string, string>|null $descriptions
 */
class LandingOffice extends Model
{
    protected $fillable = ['city', 'name', 'descriptions', 'latitude', 'longitude', 'timezone', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['descriptions' => 'array', 'latitude' => 'float', 'longitude' => 'float', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingOffices::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }
}
