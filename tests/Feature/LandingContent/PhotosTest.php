<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingContent\Editor;
use App\Models\LandingText;
use App\Models\User;
use App\Services\Landing\LandingGallery;
use App\Services\Landing\LandingTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PhotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_only_admins_open_the_photos_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/photos')->assertOk()->assertSeeText(__('landing_content.pages.photos.title'));
        $this->actingAs(User::factory()->staff()->create())->get('/app/landing-content/photos')->assertForbidden();
        $this->actingAs(User::factory()->customer()->create())->get('/app/landing-content/photos')->assertForbidden();
    }

    public function test_admin_uploads_a_photo_that_is_stored_as_webp_and_replaces_the_old_one(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.uploads.photo-video-thumbnail', UploadedFile::fake()->image('Cover Photo.png', 2400, 1350))
            ->call('save')->assertHasNoErrors();

        $row = LandingText::query()->where('key', 'photo.video-thumbnail')->firstOrFail();
        $this->assertSame('*', $row->locale);
        $this->assertMatchesRegularExpression('#^landing/photos/[A-Za-z0-9]{40}\.webp$#', (string) $row->value);
        Storage::disk('public')->assertExists((string) $row->value);
        $old = (string) $row->value;

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.uploads.photo-video-thumbnail', UploadedFile::fake()->image('new.jpg', 800, 450))
            ->call('save')->assertHasNoErrors();

        $row->refresh();
        $this->assertNotSame($old, $row->value);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists((string) $row->value);
        $this->assertSame(1, LandingText::query()->count());
    }

    public function test_saving_without_a_new_photo_keeps_the_photo(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.uploads.photo-about-company', UploadedFile::fake()->image('a.png', 600, 400))
            ->call('save')->assertHasNoErrors();

        $path = (string) LandingText::query()->where('key', 'photo.about-company')->value('value');

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])->call('save')->assertHasNoErrors();

        $this->assertSame($path, LandingText::query()->where('key', 'photo.about-company')->value('value'));
        Storage::disk('public')->assertExists($path);
    }

    public function test_taking_a_photo_away_deletes_the_file_and_brings_the_website_photo_back(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.uploads.photo-gallery-teamwork', UploadedFile::fake()->image('t.png', 600, 400))
            ->call('save')->assertHasNoErrors();

        $path = (string) LandingText::query()->where('key', 'photo.gallery-teamwork')->value('value');
        $this->assertNotNull(app(LandingTexts::class)->imageUrl('photo.gallery-teamwork'));

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.removals.photo-gallery-teamwork', true)
            ->call('save')->assertHasNoErrors();

        $this->assertSame(0, LandingText::query()->count());
        Storage::disk('public')->assertMissing($path);
        $this->assertNull(app(LandingTexts::class)->imageUrl('photo.gallery-teamwork'));
    }

    public function test_a_photo_must_be_a_small_image(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.uploads.photo-video-thumbnail', UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf'))
            ->assertHasErrors(['form.uploads.photo-video-thumbnail']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'photos'])
            ->set('form.uploads.photo-video-thumbnail', UploadedFile::fake()->image('big.png', 100, 100)->size(5000))
            ->call('save')->assertHasErrors(['form.uploads.photo-video-thumbnail']);

        $this->assertSame(0, LandingText::query()->count());
    }

    public function test_the_landing_shows_the_uploaded_photos_and_the_website_photos_until_then(): void
    {
        $this->get('/en')->assertOk()->assertSee('images/landing/photos/gallery-teamwork.webp', false);

        LandingText::query()->create(['key' => 'photo.gallery-teamwork', 'locale' => '*', 'value' => 'landing/photos/uploaded-team.webp']);
        LandingText::query()->create(['key' => 'photo.about-company', 'locale' => '*', 'value' => 'landing/photos/uploaded-company.webp']);
        LandingText::query()->create(['key' => 'photo.video-thumbnail', 'locale' => '*', 'value' => 'landing/photos/uploaded-cover.webp']);
        LandingText::query()->create(['key' => 'intro.video_id', 'locale' => '*', 'value' => 'dQw4w9WgXcQ']);

        $home = $this->get('/en')->assertOk();
        $home->assertSee('/storage/landing/photos/uploaded-team.webp', false)->assertDontSee('images/landing/photos/gallery-teamwork.webp', false)->assertSee('/storage/landing/photos/uploaded-cover.webp', false);
        $this->get('/en/about')->assertOk()->assertSee('/storage/landing/photos/uploaded-company.webp', false);
    }

    public function test_a_gallery_slide_with_only_an_uploaded_photo_still_shows(): void
    {
        $slides = app(LandingGallery::class)->slides();
        $this->assertCount(3, $slides);

        LandingText::query()->create(['key' => 'photo.gallery-teamwork', 'locale' => '*', 'value' => 'landing/photos/x.webp']);
        $this->assertCount(3, app(LandingGallery::class)->slides());
    }

    public function test_the_page_query_count_does_not_grow_with_the_photos(): void
    {
        $this->get('/en')->assertOk();

        LandingText::query()->create(['key' => 'photo.gallery-teamwork', 'locale' => '*', 'value' => 'landing/photos/a.webp']);
        DB::enableQueryLog();
        $this->get('/en')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['photo.gallery-celebration', 'photo.gallery-togetherness', 'photo.video-thumbnail', 'photo.about-company'] as $key) {
            LandingText::query()->create(['key' => $key, 'locale' => '*', 'value' => 'landing/photos/b.webp']);
        }

        DB::flushQueryLog();
        $this->get('/en')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
