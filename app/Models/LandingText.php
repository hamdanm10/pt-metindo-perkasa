<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingTexts;
use Illuminate\Database\Eloquent\Model;

/**
 * A text of the landing that the admin has set (see `config/landing_content.php`), for one language, or for all of
 * them when `locale` is `*`. Any change clears the cached texts the landing reads.
 */
class LandingText extends Model
{
    public const ALL_LOCALES = '*';

    protected $table = 'landing_contents';

    protected $fillable = ['key', 'locale', 'value'];

    protected static function booted(): void
    {
        $flush = fn () => app(LandingTexts::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }
}
