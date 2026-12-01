<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Landing;

use App\Services\Landing\LandingProfessorMessages;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

class LandingProfessorMessagesTest extends TestCase
{
    public function test_it_gives_three_lines_opening_with_the_tagline_in_every_landing_locale(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->assertSame(trans('home.hero.bubble', [], $code), app(LandingProfessorMessages::class)->all($code));
            $this->assertCount(3, app(LandingProfessorMessages::class)->all($code));
            $this->assertSame('Doctors Up All Metals', app(LandingProfessorMessages::class)->all($code)[0], "The tagline opens the bubble in {$code}.");
        }

        $this->assertNotSame(app(LandingProfessorMessages::class)->all('en'), app(LandingProfessorMessages::class)->all('id'));
    }

    public function test_it_skips_empty_lines_and_lists_the_rest_in_order(): void
    {
        Lang::addLines(['home.hero.bubble' => ['First', '', 'Third']], 'en');

        $this->assertSame(['First', 'Third'], app(LandingProfessorMessages::class)->all('en'));
    }
}
