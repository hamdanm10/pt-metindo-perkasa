<?php

declare(strict_types=1);

namespace App\Services\Landing;

/**
 * The lines the hero professor says in his speech bubble, one after another: the three lines the admin can write
 * (`home.hero.bubble.0` to `2`), else the ones in `lang/<locale>/home.php`. An empty line is skipped.
 */
class LandingProfessorMessages
{
    public function __construct(private readonly LandingTexts $texts) {}

    /**
     * @return list<string>
     */
    public function all(string $locale): array
    {
        $messages = [];

        foreach (range(0, 2) as $index) {
            $message = $this->texts->get("home.hero.bubble.{$index}", $locale);

            if ($message !== null) {
                $messages[] = $message;
            }
        }

        return $messages;
    }
}
