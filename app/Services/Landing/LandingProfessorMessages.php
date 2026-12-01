<?php

declare(strict_types=1);

namespace App\Services\Landing;

/**
 * The lines the hero professor says in his speech bubble, one after another. For now they are fixed texts in
 * `lang/<locale>/home.php` (`home.hero.bubble`); later the admin will manage them, and only this class changes.
 */
class LandingProfessorMessages
{
    /**
     * @return list<string>
     */
    public function all(string $locale): array
    {
        $messages = trans('home.hero.bubble', [], $locale);

        if (! is_array($messages)) {
            return [];
        }

        return array_values(array_filter($messages, fn (mixed $message): bool => is_string($message) && $message !== ''));
    }
}
