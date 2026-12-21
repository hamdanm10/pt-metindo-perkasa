<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingClients;
use App\Services\Landing\LandingLogoStore;
use Illuminate\Database\Eloquent\Model;

/**
 * The logo of a client or a partner on the landing (`kind`). Any change clears the cached list the landing reads, and deleting
 * a row deletes its logo file.
 */
class LandingClient extends Model
{
    public const CLIENT = 'client';

    public const PARTNER = 'partner';

    public const KINDS = [self::CLIENT, self::PARTNER];

    protected $fillable = ['kind', 'name', 'logo_path', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingClients::class)->flush();

        static::saved($flush);
        static::deleted(function (self $client) use ($flush): void {
            app(LandingLogoStore::class)->delete($client->logo_path);
            $flush();
        });
    }
}
