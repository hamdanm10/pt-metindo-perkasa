<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Landing\LandingContact;
use Database\Factories\WhatsappAgentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A customer service number of the WhatsApp button on the landing, and one contact page of the Contact section (`slug` is its
 * address, made from the name when the number is created and kept when it is renamed). `number` is digits only, with the
 * country code and no plus sign. `descriptions` is the text on the contact's page, per landing language (locale => text,
 * only the languages the admin filled in). Any change clears the cached list the landing reads.
 *
 * @property array<string, string>|null $descriptions
 */
class WhatsappAgent extends Model
{
    /** @use HasFactory<WhatsappAgentFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'number', 'descriptions', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'descriptions' => 'array'];
    }

    protected static function booted(): void
    {
        $flush = fn () => app(LandingContact::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }
}
