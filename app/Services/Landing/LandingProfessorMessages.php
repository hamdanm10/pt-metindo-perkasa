<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingBubble;
use Illuminate\Support\Facades\Cache;

/**
 * The lines the hero professor says in his speech bubble, one after another: the active bubbles the admin set, in the admin's order,
 * each with its optional picture. A language without a text for a bubble shows the English text, and a bubble with neither is skipped.
 * None, no bubble. Cached and cleared whenever a bubble changes (see `LandingBubble`).
 *
 * @phpstan-type Message array{text: string, image: string|null}
 */
class LandingProfessorMessages
{
    private const KEY = 'landing.bubbles';

    public function __construct(private readonly LandingBubbleImageStore $images) {}

    /**
     * @return list<Message>
     */
    public function all(string $locale): array
    {
        $fallback = config()->string('locales.default');
        $messages = [];

        foreach ($this->rows() as $row) {
            $text = ($row['texts'][$locale] ?? '') !== '' ? $row['texts'][$locale] : ($row['texts'][$fallback] ?? '');

            if ($row['is_active'] && $text !== '') {
                $messages[] = ['text' => $text, 'image' => $row['image_path'] === null ? null : $this->images->url($row['image_path'])];
            }
        }

        return $messages;
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * Every bubble as stored, active or not.
     *
     * @return list<array{texts: array<string, string>, image_path: string|null, is_active: bool}>
     */
    private function rows(): array
    {
        /** @var list<array{texts: array<string, string>, image_path: string|null, is_active: bool}> $rows */
        $rows = Cache::rememberForever(self::KEY, fn (): array => LandingBubble::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (LandingBubble $bubble): array => [
                'texts' => $bubble->texts,
                'image_path' => $bubble->image_path,
                'is_active' => $bubble->is_active,
            ])
            ->all());

        return $rows;
    }
}
