<?php

declare(strict_types=1);

namespace App\Actions\Whatsapp;

use App\Models\WhatsappAgent;
use Illuminate\Support\Str;

/**
 * Saves a WhatsApp number. A new one goes last in the admin's order, starts active, and gets the address of its contact
 * page from its name. The address stays the same when the name changes later, so shared links keep working.
 */
class SaveWhatsappAgent
{
    /**
     * @param  array<string, string>  $descriptions  The text of the contact's page per language; blank ones are dropped.
     */
    public function execute(?WhatsappAgent $agent, string $name, string $number, array $descriptions = []): WhatsappAgent
    {
        if ($agent === null) {
            $last = WhatsappAgent::query()->max('position');

            $agent = new WhatsappAgent([
                'position' => is_numeric($last) ? (int) $last + 1 : 0,
                'is_active' => true,
                'slug' => $this->uniqueSlug($name),
            ]);
        }

        $agent->fill([
            'name' => $name,
            'number' => $number,
            'descriptions' => array_filter($descriptions, fn (string $text): bool => $text !== '') ?: null,
        ])->save();

        return $agent;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'contact';
        $slug = $base;

        for ($i = 2; WhatsappAgent::query()->where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
