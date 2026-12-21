<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingTestimonial;
use Illuminate\Support\Facades\Cache;

/**
 * The testimonial beside the clients slides and the one beside the partners slide, in the language of the page: the first active one
 * of the kind with a quote in that language, and none when there is no such testimonial. Cached and cleared whenever a testimonial
 * changes (see `LandingTestimonial`).
 *
 * @phpstan-type Testimonial array{quote: string, name: string, role: string|null}
 */
class LandingTestimonials
{
    private const KEY = 'landing.testimonials';

    /**
     * @return array{clients: Testimonial|null, partners: Testimonial|null}
     */
    public function all(): array
    {
        return ['clients' => $this->of('client'), 'partners' => $this->of('partner')];
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * @return Testimonial|null
     */
    private function of(string $kind): ?array
    {
        $locale = app()->getLocale();

        foreach ($this->rows() as $row) {
            $quote = $row['quotes'][$locale] ?? '';

            if ($row['kind'] === $kind && $row['is_active'] && $quote !== '') {
                return ['quote' => $quote, 'name' => $row['name'], 'role' => ($row['roles'][$locale] ?? '') ?: null];
            }
        }

        return null;
    }

    /**
     * Every testimonial as stored, active or not.
     *
     * @return list<array{kind: string, name: string, quotes: array<string, string>, roles: array<string, string>, is_active: bool}>
     */
    private function rows(): array
    {
        /** @var list<array{kind: string, name: string, quotes: array<string, string>, roles: array<string, string>, is_active: bool}> $rows */
        $rows = Cache::rememberForever(self::KEY, fn (): array => LandingTestimonial::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (LandingTestimonial $testimonial): array => [
                'kind' => $testimonial->kind,
                'name' => $testimonial->name,
                'quotes' => $testimonial->quotes,
                'roles' => $testimonial->roles ?? [],
                'is_active' => $testimonial->is_active,
            ])
            ->all());

        return $rows;
    }
}
