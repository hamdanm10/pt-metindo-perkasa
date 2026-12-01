<?php

declare(strict_types=1);

namespace Tests\Unit\Actions\Processes;

use App\Actions\Processes\SaveProcess;
use App\Models\Process;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SaveProcessVideoTest extends TestCase
{
    use RefreshDatabase;

    private function save(Process $process, ?UploadedFile $file = null, ?string $url = null, bool $remove = false): Process
    {
        return app(SaveProcess::class)->execute($process, $process->name, $process->slug, $process->process_category_id, true, ['en' => 'Text'], [], $file, $url, $remove)->refresh();
    }

    public function test_an_upload_replaces_a_link_and_is_stored_under_a_random_name(): void
    {
        Storage::fake('public');
        $process = Process::factory()->create(['video_url' => 'https://youtu.be/dQw4w9WgXcQ']);

        $process = $this->save($process, UploadedFile::fake()->create('my flow.mp4', 100, 'video/mp4'));

        $this->assertNull($process->video_url);
        $this->assertNotNull($process->video_path);
        $this->assertMatchesRegularExpression('#^processes/videos/[A-Za-z0-9]{40}\.mp4$#', $process->video_path);
        Storage::disk('public')->assertExists($process->video_path);
    }

    public function test_a_link_or_removing_deletes_the_uploaded_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('processes/videos/old.mp4', 'x');
        $process = Process::factory()->create(['video_path' => 'processes/videos/old.mp4']);

        $process = $this->save($process, url: 'https://vimeo.com/76979871');

        $this->assertNull($process->video_path);
        $this->assertSame('https://vimeo.com/76979871', $process->video_url);
        Storage::disk('public')->assertMissing('processes/videos/old.mp4');

        $process = $this->save($process, remove: true);

        $this->assertNull($process->video_path);
        $this->assertNull($process->video_url);
    }

    public function test_a_new_upload_deletes_the_old_file_and_nothing_given_keeps_the_video(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('processes/videos/old.mp4', 'x');
        $process = Process::factory()->create(['video_path' => 'processes/videos/old.mp4']);

        $process = $this->save($process);
        $this->assertSame('processes/videos/old.mp4', $process->video_path);
        Storage::disk('public')->assertExists('processes/videos/old.mp4');

        $process = $this->save($process, UploadedFile::fake()->create('new.webm', 100, 'video/webm'));
        $this->assertStringEndsWith('.webm', (string) $process->video_path);
        Storage::disk('public')->assertMissing('processes/videos/old.mp4');
        Storage::disk('public')->assertExists((string) $process->video_path);
    }
}
