<?php

declare(strict_types=1);

namespace Tests\Feature\Landing;

use App\Models\Process;
use App\Models\ProcessCategory;
use App\Services\Landing\LandingProcesses;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProcessVideoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function process(array $attributes = []): Process
    {
        $process = Process::factory()->for(ProcessCategory::factory()->create(['is_active' => true]))->create(['slug' => 'alkaline-zinc', 'is_active' => true] + $attributes);
        $process->steps()->create(['name' => 'Degreasing', 'position' => 0]);
        app(LandingProcesses::class)->flush();

        return $process;
    }

    public function test_a_youtube_link_shows_a_video_button_and_a_player_that_loads_on_open(): void
    {
        $this->process(['video_url' => 'https://youtu.be/dQw4w9WgXcQ']);

        $this->get('/en/process/alkaline-zinc')->assertOk()
            ->assertSeeInOrder(['data-diagram-open', 'data-video-open'], false)
            ->assertSee(__('pages.process.view_video', [], 'en'))
            ->assertSee('data-video-dialog', false)
            ->assertSee('<iframe data-video-media data-src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"', false)
            ->assertDontSee('autoplay', false);
    }

    public function test_an_uploaded_video_plays_in_a_video_element_with_controls(): void
    {
        Storage::fake('public');
        $process = $this->process(['video_path' => 'processes/videos/flow.mp4']);

        $this->get('/en/process/alkaline-zinc')->assertOk()
            ->assertSee('<video data-video-media data-src="'.Storage::disk('public')->url((string) $process->video_path).'" controls', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_a_direct_file_link_plays_in_a_video_element(): void
    {
        $this->process(['video_url' => 'https://cdn.example.com/flow.webm']);

        $this->get('/en/process/alkaline-zinc')->assertOk()
            ->assertSee('<video data-video-media data-src="https://cdn.example.com/flow.webm"', false);
    }

    public function test_a_process_without_a_video_has_no_video_button(): void
    {
        $this->process();

        $this->get('/en/process/alkaline-zinc')->assertOk()
            ->assertSee('data-diagram-open', false)
            ->assertDontSee('data-video-open', false)
            ->assertDontSee('data-video-dialog', false);
    }

    public function test_a_process_without_steps_still_shows_its_video(): void
    {
        $process = $this->process(['video_url' => 'https://vimeo.com/76979871']);
        $process->steps()->delete();
        app(LandingProcesses::class)->flush();

        $this->get('/en/process/alkaline-zinc')->assertOk()
            ->assertDontSee('data-diagram-open', false)
            ->assertSee('data-video-open', false)
            ->assertSee('https://player.vimeo.com/video/76979871', false);
    }

    public function test_the_button_and_dialog_label_are_in_every_landing_language(): void
    {
        $this->process(['video_url' => 'https://youtu.be/dQw4w9WgXcQ']);

        foreach (config()->array('locales.landing') as $locale) {
            $this->assertNotSame('pages.process.view_video', __('pages.process.view_video', [], $locale));
            $this->assertNotSame('pages.process.process_video', __('pages.process.process_video', [], $locale));

            $this->get("/{$locale}/process/alkaline-zinc")->assertOk()
                ->assertSee(__('pages.process.view_video', [], $locale))
                ->assertSee(__('pages.process.process_video', [], $locale));
        }
    }

    public function test_a_catalog_cached_before_videos_existed_is_not_used(): void
    {
        $this->process(['video_url' => 'https://youtu.be/dQw4w9WgXcQ']);

        // The shape cached by the release before process videos: no `video` key.
        Cache::forever('landing.processes.en', [[
            'slug' => 'old', 'name' => 'Old', 'description' => null, 'image' => null,
            'processes' => [['slug' => 'alkaline-zinc', 'name' => 'Alkaline Zinc', 'description' => null, 'steps' => []]],
        ]]);

        $this->get('/en/process/alkaline-zinc')->assertOk()->assertSee('data-video-open', false);
    }
}
