<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingMarketplaces;
use Illuminate\Database\Eloquent\Model;

/**
 * An online store of the hero's E-commerce dialog. Any change clears the cached list the landing reads.
 */
class LandingMarketplace extends Model
{
    protected $fillable = ['name', 'url', 'color', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingMarketplaces::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }
}
