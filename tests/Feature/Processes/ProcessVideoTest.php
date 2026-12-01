<?php

declare(strict_types=1);

namespace Tests\Feature\Processes;

use App\Livewire\Processes\Editor;
use App\Livewire\Processes\Index;
use App\Models\Process;
use App\Models\ProcessCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ProcessVideoTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /**
     * @return Testable<Component>
     */
    private function newProcess(): Testable
    {
        return Livewire::actingAs($this->admin())->test(Editor::class)
            ->set('form.name', 'Alkaline Zinc')
            ->set('form.processCategoryId', (string) ProcessCategory::factory()->create()->id)
            ->set('form.descriptions.en', 'Zinc flow.');
    }

    public function test_admin_uploads_a_video_file(): void
    {
        Storage::fake('public');

        $this->newProcess()
            ->assertDontSeeHtml('id="form-video"')
            ->set('form.videoSource', 'file')
            ->assertSeeHtml('id="form-video"')
            ->set('form.video', UploadedFile::fake()->create('flow.mp4', 2000, 'video/mp4'))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.processes.index'));

        $process = Process::query()->sole();
        $this->assertNull($process->video_url);
        Storage::disk('public')->assertExists((string) $process->video_path);
    }

    public function test_admin_links_a_video_from_another_website(): void
    {
        $this->newProcess()
            ->set('form.videoSource', 'url')
            ->assertSeeHtml('id="form-videoUrl"')
            ->set('form.videoUrl', '  https://www.youtube.com/watch?v=dQw4w9WgXcQ  ')
            ->call('save')
            ->assertHasNoErrors();

        $process = Process::query()->sole();
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $process->video_url);
        $this->assertNull($process->video_path);
    }

    public function test_the_upload_must_be_an_mp4_or_webm_within_50_mb(): void
    {
        Storage::fake('public');
        $component = $this->newProcess()->set('form.videoSource', 'file');

        $component->call('save')->assertHasErrors(['form.video' => 'required']);
        $component->set('form.video', UploadedFile::fake()->create('big.mp4', 51201, 'video/mp4'))->assertHasErrors(['form.video']);
        $component->set('form.video', UploadedFile::fake()->create('flow.mov', 100, 'video/quicktime'))->assertHasErrors(['form.video']);
        $component->set('form.video', UploadedFile::fake()->create('flow.webm', 100, 'video/webm'))->assertHasNoErrors(['form.video']);
    }

    public function test_the_link_must_be_https_and_playable_on_the_page(): void
    {
        $component = $this->newProcess()->set('form.videoSource', 'url');

        $component->call('save')->assertHasErrors(['form.videoUrl' => 'required']);
        $component->set('form.videoUrl', 'http://youtu.be/dQw4w9WgXcQ')->call('save')->assertHasErrors(['form.videoUrl']);
        $component->set('form.videoUrl', 'https://example.com/page')->call('save')
            ->assertHasErrors(['form.videoUrl'])
            ->assertSee(__('processes.messages.video_url_unplayable'));
        $this->assertSame(0, Process::query()->count());
    }

    public function test_the_unchosen_kind_is_not_checked_or_saved(): void
    {
        $this->newProcess()
            ->set('form.videoSource', 'url')
            ->set('form.videoUrl', 'https://example.com/page')
            ->set('form.videoSource', '')
            ->call('save')
            ->assertHasNoErrors();

        $process = Process::query()->sole();
        $this->assertNull($process->video_url);
        $this->assertNull($process->video_path);
    }

    public function test_editing_keeps_the_uploaded_file_and_no_video_removes_it(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('processes/videos/old.mp4', 'x');
        $process = Process::factory()->create(['video_path' => 'processes/videos/old.mp4']);
        $process->translations()->create(['locale' => 'en', 'description' => 'Text']);

        Livewire::actingAs($this->admin())->test(Editor::class, ['process' => $process])
            ->assertSet('form.videoSource', 'file')
            ->assertSee(__('processes.video_current'))
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('processes/videos/old.mp4', $process->refresh()->video_path);

        Livewire::actingAs($this->admin())->test(Editor::class, ['process' => $process])
            ->set('form.videoSource', '')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull($process->refresh()->video_path);
        Storage::disk('public')->assertMissing('processes/videos/old.mp4');
    }

    public function test_editing_a_linked_video_shows_the_link(): void
    {
        $process = Process::factory()->create(['video_url' => 'https://vimeo.com/76979871']);

        Livewire::actingAs($this->admin())->test(Editor::class, ['process' => $process])
            ->assertSet('form.videoSource', 'url')
            ->assertSet('form.videoUrl', 'https://vimeo.com/76979871');
    }

    public function test_deleting_a_process_deletes_its_video_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('processes/videos/a.mp4', 'x');
        $process = Process::factory()->create(['video_path' => 'processes/videos/a.mp4']);

        Livewire::actingAs($this->admin())->test(Index::class)->call('delete', $process->id);

        $this->assertDatabaseMissing('processes', ['id' => $process->id]);
        Storage::disk('public')->assertMissing('processes/videos/a.mp4');
    }

    public function test_the_dashboard_texts_exist_in_english_and_indonesian(): void
    {
        foreach (['en', 'id'] as $locale) {
            foreach (['processes.fields.video', 'processes.hints.video_url', 'processes.video_sources.video_file', 'processes.messages.video_url_unplayable'] as $key) {
                $this->assertNotSame($key, __($key, [], $locale));
            }
        }
    }

    public function test_an_upload_the_server_refuses_explains_the_limit(): void
    {
        foreach (['en', 'id'] as $locale) {
            app()->setLocale($locale);
            $message = __('processes.messages.video_upload_failed', ['size' => (int) floor(UploadedFile::getMaxFilesize() / 1048576)]);

            $this->newProcess()
                ->set('form.videoSource', 'file')
                ->call('_uploadErrored', 'form.video', null, false)
                ->assertHasErrors(['form.video'])
                ->assertSee($message)
                ->assertDontSee('form.video failed');
        }
    }
}
