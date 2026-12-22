<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Landing;

use App\Models\LandingBubble;
use App\Services\Landing\LandingProfessorMessages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingProfessorMessagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, string>  $texts
     */
    private function bubble(array $texts, ?string $image = null, bool $active = true): LandingBubble
    {
        static $position = 0;

        return LandingBubble::query()->create(['texts' => $texts, 'image_path' => $image, 'position' => $position++, 'is_active' => $active]);
    }

    public function test_it_gives_nothing_without_bubbles(): void
    {
        $this->assertSame([], app(LandingProfessorMessages::class)->all('en'));
    }

    public function test_it_lists_the_active_bubbles_in_order_with_their_optional_picture(): void
    {
        Storage::fake('public');

        $this->bubble(['en' => 'First'], 'landing/bubbles/a.webp');
        $this->bubble(['en' => 'Hidden'], null, false);
        $this->bubble(['en' => 'Second']);

        $lines = app(LandingProfessorMessages::class)->all('en');

        $this->assertSame(['First', 'Second'], array_column($lines, 'text'));
        $this->assertSame(Storage::disk('public')->url('landing/bubbles/a.webp'), $lines[0]['image']);
        $this->assertNull($lines[1]['image']);
    }

    public function test_a_language_without_a_text_shows_the_english_one_and_a_bubble_with_neither_is_skipped(): void
    {
        $this->bubble(['en' => 'Hello', 'id' => 'Halo']);
        $this->bubble(['en' => 'Only English']);
        $this->bubble(['ja' => 'こんにちは']);

        $this->assertSame(['Halo', 'Only English'], array_column(app(LandingProfessorMessages::class)->all('id'), 'text'));
        $this->assertSame(['Hello', 'Only English'], array_column(app(LandingProfessorMessages::class)->all('zh'), 'text'));
    }

    public function test_a_change_clears_the_cached_list(): void
    {
        $bubble = $this->bubble(['en' => 'Before']);
        $this->assertSame(['Before'], array_column(app(LandingProfessorMessages::class)->all('en'), 'text'));

        $bubble->update(['texts' => ['en' => 'After']]);
        $this->assertSame(['After'], array_column(app(LandingProfessorMessages::class)->all('en'), 'text'));

        $bubble->delete();
        $this->assertSame([], app(LandingProfessorMessages::class)->all('en'));
    }
}
