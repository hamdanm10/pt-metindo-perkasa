<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Landing;

use App\Services\Landing\LandingProfessorMessages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsLandingContent;
use Tests\TestCase;

class LandingProfessorMessagesTest extends TestCase
{
    use RefreshDatabase;
    use SeedsLandingContent;

    public function test_it_gives_three_lines_opening_with_the_tagline_in_every_landing_locale(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->assertSame(trans('home.hero.bubble', [], $code), app(LandingProfessorMessages::class)->all($code));
            $this->assertCount(3, app(LandingProfessorMessages::class)->all($code));
            $this->assertSame('Doctors Up All Metals', app(LandingProfessorMessages::class)->all($code)[0], "The tagline opens the bubble in {$code}.");
        }

        $this->assertNotSame(app(LandingProfessorMessages::class)->all('en'), app(LandingProfessorMessages::class)->all('id'));
    }

    public function test_it_skips_a_missing_line_and_lists_the_rest_in_order(): void
    {
        $this->landing('home.hero.bubble.1', null, 'en');

        $this->assertSame([trans('home.hero.bubble.0', [], 'en'), trans('home.hero.bubble.2', [], 'en')], app(LandingProfessorMessages::class)->all('en'));
    }
}
