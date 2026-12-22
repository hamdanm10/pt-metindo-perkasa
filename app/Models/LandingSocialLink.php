<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingSocialLinks;
use Illuminate\Database\Eloquent\Model;

/**
 * A social media account of the company on the Contact page. `platform` is a key of `PLATFORMS`. Any change clears the cached list
 * the landing reads.
 */
class LandingSocialLink extends Model
{
    /** The platforms the landing has an icon for, with the name shown next to it (brand names are not translated). */
    public const PLATFORMS = [
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'linkedin' => 'LinkedIn',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'x' => 'X',
    ];

    protected $fillable = ['platform', 'url', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingSocialLinks::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }
}
