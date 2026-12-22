<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingBubbles\Editor;
use App\Livewire\LandingBubbles\Index;
use App\Models\LandingBubble;
use App\Models\User;
use App\Services\Landing\LandingBubbleImageStore;
use App\Services\Landing\LandingProfessorMessages;
use App\Services\Landing\SvgSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class BubblesTest extends TestCase
{
    use RefreshDatabase;

    private const CLEAN_SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><circle cx="5" cy="5" r="4" fill="#d6283a"/></svg>';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    /**
     * @param  array<string, string>  $texts
     */
    private function bubble(array $texts = ['en' => 'Hello'], ?string $image = null, bool $active = true): LandingBubble
    {
        static $position = 0;

        return LandingBubble::query()->create(['texts' => $texts, 'image_path' => $image, 'position' => $position++, 'is_active' => $active]);
    }

    private function svg(string $content, string $name = 'icon.svg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }

    public function test_only_admins_open_the_pages(): void
    {
        $bubble = $this->bubble();

        foreach (['/app/landing-bubbles', '/app/landing-bubbles/create', "/app/landing-bubbles/{$bubble->id}/edit"] as $url) {
            $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
        }

        auth()->logout();
        $this->get('/app/landing-bubbles')->assertRedirect(route('app.login'));
        Livewire::actingAs(User::factory()->staff()->create())->test(Index::class)->assertForbidden();
        Livewire::actingAs(User::factory()->staff()->create())->test(Editor::class)->assertForbidden();
    }

    public function test_admin_adds_a_bubble_without_a_picture_and_only_the_filled_languages_are_kept(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.texts.en', ' Doctors Up All Metals ')
            ->set('form.texts.id', 'Dokter Semua Logam')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-bubbles.index'));

        $bubble = LandingBubble::query()->firstOrFail();
        $this->assertSame(['en' => 'Doctors Up All Metals', 'id' => 'Dokter Semua Logam'], $bubble->texts);
        $this->assertNull($bubble->image_path);
        $this->assertTrue($bubble->is_active);
    }

    public function test_the_english_text_is_required_and_every_text_is_limited(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.id', 'Hanya Indonesia')
            ->call('save')->assertHasErrors(['form.texts.en' => 'required']);

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', str_repeat('a', 91))
            ->call('save')->assertHasErrors(['form.texts.en' => 'max']);

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', 'ok')
            ->set('form.texts.ja', str_repeat('あ', 91))
            ->call('save')->assertHasErrors(['form.texts.ja' => 'max']);

        $this->assertSame(0, LandingBubble::query()->count());
    }

    public function test_a_raster_picture_is_stored_small_as_webp_and_can_be_replaced_or_removed(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', 'With picture')
            ->set('form.image', UploadedFile::fake()->image('Big Name.png', 900, 600))
            ->call('save')->assertHasNoErrors();

        $bubble = LandingBubble::query()->firstOrFail();
        $first = $bubble->image_path;
        $this->assertMatchesRegularExpression('#^landing/bubbles/[A-Za-z0-9]{40}\.webp$#', (string) $first);
        Storage::disk('public')->assertExists((string) $first);
        $raw = Storage::disk('public')->get((string) $first);
        $this->assertIsString($raw);
        $size = getimagesizefromstring($raw);
        $this->assertIsArray($size);
        $this->assertLessThanOrEqual(128, max($size[0], $size[1]));

        // Saving without a new file keeps the picture.
        Livewire::actingAs($admin)->test(Editor::class, ['bubble' => $bubble])
            ->assertSet('form.texts.en', 'With picture')
            ->set('form.texts.en', 'Renamed')->call('save')->assertHasNoErrors();
        $this->assertSame($first, $bubble->refresh()->image_path);

        // A new file replaces it, and the old file is deleted.
        Livewire::actingAs($admin)->test(Editor::class, ['bubble' => $bubble])
            ->set('form.image', UploadedFile::fake()->image('new.jpg', 200, 200))->call('save')->assertHasNoErrors();
        $second = $bubble->refresh()->image_path;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing((string) $first);
        Storage::disk('public')->assertExists((string) $second);

        // Remove takes the picture away and deletes the file.
        Livewire::actingAs($admin)->test(Editor::class, ['bubble' => $bubble])
            ->set('form.removeImage', true)->call('save')->assertHasNoErrors();
        $this->assertNull($bubble->refresh()->image_path);
        Storage::disk('public')->assertMissing((string) $second);
    }

    public function test_the_picture_must_be_a_small_image(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', 'x')
            ->set('form.image', UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf'))
            ->call('save')->assertHasErrors(['form.image']);

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', 'x')
            ->set('form.image', UploadedFile::fake()->image('big.png', 100, 100)->size(301))
            ->call('save')->assertHasErrors(['form.image' => 'max']);

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', 'x')
            ->set('form.image', UploadedFile::fake()->image('ok.png', 100, 100)->size(299))
            ->call('save')->assertHasNoErrors();
    }

    public function test_an_svg_is_accepted_cleaned_and_kept_as_svg(): void
    {
        $dirty = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 10 10" onload="alert(1)">'
            .'<script>alert(1)</script><a xlink:href="javascript:alert(1)"><circle cx="5" cy="5" r="4" onclick="x()"/></a>'
            .'<foreignObject><div>hi</div></foreignObject><image href="https://evil.test/x.png"/><style>circle{fill:url(https://evil.test)}</style>'
            .'<rect width="2" height="2" fill="url(#g)"/></svg>';

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.texts.en', 'Vector')
            ->set('form.image', $this->svg($dirty))
            ->call('save')->assertHasNoErrors();

        $path = (string) LandingBubble::query()->firstOrFail()->image_path;
        $this->assertMatchesRegularExpression('#^landing/bubbles/[A-Za-z0-9]{40}\.svg$#', $path);

        $stored = Storage::disk('public')->get($path);
        $this->assertIsString($stored);
        $this->assertStringContainsString('<circle', $stored);
        $this->assertStringContainsString('fill="url(#g)"', $stored);

        foreach (['script', 'onload', 'onclick', 'javascript', 'foreignObject', 'evil.test', '<image', '<style'] as $bad) {
            $this->assertStringNotContainsString($bad, $stored);
        }
    }

    public function test_an_svg_that_cannot_be_cleaned_is_refused(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['<html><body>not svg</body></html>', '<?xml version="1.0"?><!DOCTYPE svg [<!ENTITY a "b">]><svg xmlns="http://www.w3.org/2000/svg">&a;</svg>', '<svg xmlns="http://www.w3.org/2000/svg"><g></svg>'] as $content) {
            Livewire::actingAs($admin)->test(Editor::class)
                ->set('form.texts.en', 'x')
                ->set('form.image', $this->svg($content))
                ->call('save')->assertHasErrors(['form.image']);
        }

        $this->assertSame(0, LandingBubble::query()->count());
    }

    public function test_the_sanitizer_keeps_a_plain_drawing_and_rejects_other_files(): void
    {
        $sanitizer = app(SvgSanitizer::class);

        $this->assertStringContainsString('<circle', (string) $sanitizer->sanitize(self::CLEAN_SVG));
        $this->assertNull($sanitizer->sanitize(''));
        $this->assertNull($sanitizer->sanitize('<div></div>'));
        $this->assertTrue(app(LandingBubbleImageStore::class)->accepts(UploadedFile::fake()->image('a.png')));
    }

    public function test_the_list_follows_the_number_of_bubbles_and_can_move_toggle_and_delete(): void
    {
        $admin = User::factory()->admin()->create();
        $a = $this->bubble(['en' => 'Alpha'], 'landing/bubbles/a.webp');
        $b = $this->bubble(['en' => 'Beta']);
        $c = $this->bubble(['en' => 'Gamma']);
        Storage::disk('public')->put('landing/bubbles/a.webp', 'x');

        $index = Livewire::actingAs($admin)->test(Index::class)->assertSeeText(['Alpha', 'Beta', 'Gamma']);
        $this->assertSame(['Alpha', 'Beta', 'Gamma'], $index->viewData('bubbles')->map(fn (LandingBubble $bubble) => $bubble->texts['en'])->all());

        $index->call('move', $c->id, 'up');
        $this->assertSame([$a->id, $c->id, $b->id], $index->viewData('bubbles')->pluck('id')->all());

        $index->call('toggle', $b->id);
        $this->assertFalse($b->refresh()->is_active);
        $this->assertSame(['Alpha', 'Gamma'], array_column(app(LandingProfessorMessages::class)->all('en'), 'text'));

        $index->call('delete', $a->id)->assertSeeText(__('landing_lists.bubbles.messages.deleted'));
        Storage::disk('public')->assertMissing('landing/bubbles/a.webp');
        $this->assertSame(2, LandingBubble::query()->count());
    }

    public function test_the_list_runs_the_same_number_of_queries_however_many_bubbles_there_are(): void
    {
        $admin = User::factory()->admin()->create();
        $count = function () use ($admin): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            Livewire::actingAs($admin)->test(Index::class);

            return count(DB::getQueryLog());
        };

        $this->bubble();
        $few = $count();

        foreach (range(1, 6) as $number) {
            $this->bubble(['en' => "Line {$number}"], 'landing/bubbles/x.webp');
        }

        $this->assertSame($few, $count());
    }

    public function test_the_admin_cannot_add_more_than_the_limit(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, LandingBubble::MAX) as $number) {
            $this->bubble(['en' => "Line {$number}"]);
        }

        Livewire::actingAs($admin)->test(Index::class)->assertDontSee(route('app.landing-bubbles.create'), false);

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.texts.en', 'One too many')
            ->call('save')->assertHasErrors(['form.texts.en']);

        $this->assertSame(LandingBubble::MAX, LandingBubble::query()->count());

        // An existing bubble can still be changed at the limit.
        Livewire::actingAs($admin)->test(Editor::class, ['bubble' => LandingBubble::query()->firstOrFail()])
            ->set('form.texts.en', 'Changed')->call('save')->assertHasNoErrors();
    }

    public function test_the_home_page_content_page_links_to_the_bubbles(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/home')->assertOk()->assertSee(route('app.landing-bubbles.index'), false);
    }
}
