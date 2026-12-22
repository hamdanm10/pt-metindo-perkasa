<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingBubbleImageStore;
use App\Services\Landing\LandingProfessorMessages;
use Illuminate\Database\Eloquent\Model;

/**
 * A line of the hero professor's speech bubble. `texts` is per landing language (locale => text, only the languages the admin filled in),
 * `image_path` the optional small picture left of the text. Any change clears the cached list the landing reads, and deleting a row
 * deletes its picture file.
 *
 * @property array<string, string> $texts
 */
class LandingBubble extends Model
{
    /** The most bubbles the admin can have, so the hero does not cycle through a long list. */
    public const MAX = 10;

    protected $fillable = ['texts', 'image_path', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['texts' => 'array', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingProfessorMessages::class)->flush();

        static::saved($flush);
        static::deleted(function (self $bubble) use ($flush): void {
            app(LandingBubbleImageStore::class)->delete($bubble->image_path);
            $flush();
        });
    }
}
