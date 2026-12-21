<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingTestimonial;
use Illuminate\Support\Facades\Cache;

/**
 * The testimonial beside the clients slides and the one beside the partners slide, in the language of the page (a language the admin
 * left empty shows the English text). Once the admin has added a testimonial of a kind, its first active one with a quote is
 * shown, and none when all are off. Until then the sample text of the site is shown. Cached and cleared whenever a testimonial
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
        return ['clients' => $this->of('client', 'clients'), 'partners' => $this->of('partner', 'partners')];
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * @return Testimonial|null
     */
    private function of(string $kind, string $key): ?array
    {
        $rows = array_values(array_filter($this->rows(), fn (array $row): bool => $row['kind'] === $kind));

        if ($rows === []) {
            return $this->sample($key);
        }

        $locale = app()->getLocale();
        $fallback = config()->string('locales.default');

        foreach ($rows as $row) {
            $quote = ($row['quotes'][$locale] ?? '') ?: ($row['quotes'][$fallback] ?? '');

            if ($row['is_active'] && $quote !== '') {
                return [
                    'quote' => $quote,
                    'name' => $row['name'],
                    'role' => ($row['roles'][$locale] ?? '') ?: ($row['roles'][$fallback] ?? '') ?: null,
                ];
            }
        }

        return null;
    }

    /**
     * Example texts without a company logo, so an invented quote is never tied to a real company.
     *
     * @return Testimonial
     */
    private function sample(string $key): array
    {
        return $key === 'clients'
            ? ['quote' => 'The Metindo team understood our finishing requirements from the first meeting. Coating quality stayed consistent across every batch, and delivery was always on schedule.', 'name' => 'Sample Customer', 'role' => 'Production Manager']
            : ['quote' => 'Working with Metindo as a supply partner has been smooth. Their technical support helps our team solve process issues quickly, and the chemicals always arrive as specified.', 'name' => 'Sample Partner', 'role' => 'Business Development'];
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
