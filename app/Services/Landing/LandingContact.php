<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\WhatsappAgent;
use Illuminate\Support\Facades\Cache;

/**
 * The customer service numbers of the landing (WhatsApp buttons, every phone line, and one contact page each), as the admin set them in the
 * dashboard: active numbers only, in the admin's order. No numbers, no button. Cached and cleared
 * whenever a number changes (see `WhatsappAgent`).
 *
 * @phpstan-type Agent array{name: string, slug: string, number: string, display: string}
 */
class LandingContact
{
    private const KEY = 'landing.whatsapp';

    /**
     * @return list<Agent>
     */
    public function agents(): array
    {
        /** @var list<Agent> $agents */
        $agents = Cache::rememberForever(self::KEY, fn (): array => WhatsappAgent::query()
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id')
            ->get(['name', 'slug', 'number'])
            ->map(fn (WhatsappAgent $agent): array => ['name' => $agent->name, 'slug' => $agent->slug, 'number' => $agent->number, 'display' => $this->display($agent->number)])
            ->all());

        return $agents;
    }

    /**
     * The active contact with this address, or null when there is none (the page is then a 404).
     *
     * @return Agent|null
     */
    public function find(string $slug): ?array
    {
        foreach ($this->agents() as $agent) {
            if ($agent['slug'] === $slug) {
                return $agent;
            }
        }

        return null;
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /** A chat link for a number, with the greeting already typed in. */
    public function url(string $number): string
    {
        return 'https://wa.me/'.$number.'?text='.rawurlencode(__('chat.whatsapp.message'));
    }

    /** A call link for a number. */
    public function tel(string $number): string
    {
        return 'tel:+'.$number;
    }

    private function display(string $number): string
    {
        return '+'.$number;
    }
}
