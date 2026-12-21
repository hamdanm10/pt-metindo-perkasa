<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Livewire\Products\Editor;
use App\Livewire\Products\Index;
use App\Models\Process;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_open_the_pages(): void
    {
        $product = Product::factory()->create();

        foreach (['/app/products', '/app/products/create', "/app/products/{$product->id}/edit"] as $url) {
            $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
        }

        auth()->logout();
        $this->get('/app/products')->assertRedirect(route('app.login'));
    }

    public function test_staff_cannot_use_the_livewire_components(): void
    {
        $staff = User::factory()->staff()->create();

        Livewire::actingAs($staff)->test(Index::class)->assertForbidden();
        Livewire::actingAs($staff)->test(Editor::class)->assertForbidden();
    }

    public function test_the_menu_item_is_for_admins_only(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/dashboard')->assertSee(route('app.products.index'), false);
        $this->actingAs(User::factory()->staff()->create())->get('/app/dashboard')->assertDontSee(route('app.products.index'), false);
    }

    public function test_admin_adds_a_product_with_links_languages_documents_and_a_video(): void
    {
        Storage::fake('public');

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', '  Epclen 62  ')
            ->set('form.price', '125000')
            ->set('form.documentSources.brochure', 'url')
            ->set('form.documentUrls.brochure', 'https://example.com/brochure')
            ->set('form.documentSources.msds', 'file')
            ->set('form.documentFiles.msds', UploadedFile::fake()->create('msds.pdf', 200, 'application/pdf'))
            ->set('form.documentSources.tds', 'file')
            ->set('form.documentFiles.tds', UploadedFile::fake()->create('sheet.pdf', 200, 'application/pdf'))
            ->set('form.documentSources.coa', 'url')
            ->set('form.documentUrls.coa', 'https://example.com/coa.pdf')
            ->set('form.videoSource', 'url')
            ->set('form.videoUrl', 'https://youtu.be/dQw4w9WgXcQ')
            ->call('addLink')
            ->set('form.links.0.label', ' Tokopedia ')
            ->set('form.links.0.url', 'https://tokopedia.com/epclen')
            ->call('addLink')
            ->set('form.links.1.label', 'Shopee')
            ->set('form.links.1.url', 'https://shopee.co.id/epclen')
            ->set('form.descriptions.en', 'A soak cleaner.')
            ->set('form.descriptions.id', 'Pembersih rendam.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.products.index'));

        $product = Product::query()->with(['translations', 'links'])->firstOrFail();
        $this->assertSame('Epclen 62', $product->name);
        $this->assertSame('epclen-62', $product->slug);
        $this->assertSame(125000, $product->price);
        $this->assertTrue($product->is_active);
        $this->assertSame('https://example.com/brochure', $product->brochure_url);
        $this->assertNull($product->brochure_path);
        $this->assertNotNull($product->msds_path);
        $this->assertNull($product->msds_url);
        $this->assertNotNull($product->tds_path);
        Storage::disk('public')->assertExists((string) $product->msds_path);
        Storage::disk('public')->assertExists((string) $product->tds_path);
        $this->assertSame('https://example.com/coa.pdf', $product->coa_url);
        $this->assertSame('https://youtu.be/dQw4w9WgXcQ', $product->video_url);
        $this->assertNull($product->video_path);
        $this->assertSame(['en', 'id'], $product->translations->pluck('locale')->sort()->values()->all());
        $this->assertSame(['Tokopedia', 'Shopee'], $product->links->pluck('label')->all());
        $this->assertSame([0, 1], $product->links->pluck('position')->all());
    }

    public function test_optional_fields_are_saved_as_null_and_empty_link_rows_are_ignored(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', 'Plain')
            ->set('form.descriptions.en', 'Text')
            ->call('addLink')
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::query()->with('links')->firstOrFail();
        $this->assertNull($product->price);

        foreach (Product::MEDIA as $kind) {
            $this->assertNull($product->{"{$kind}_path"});
            $this->assertNull($product->{"{$kind}_url"});
        }

        $this->assertCount(0, $product->links);
    }

    public function test_english_is_required_and_empty_languages_are_not_saved(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', 'No English')
            ->set('form.descriptions.id', 'Hanya Indonesia')
            ->call('save');

        $component->assertHasErrors(['form.descriptions']);
        $this->assertSame(0, Product::query()->count());
    }

    public function test_the_name_is_validated_and_must_be_unique(): void
    {
        Product::factory()->create(['name' => 'Taken', 'slug' => 'taken']);
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.descriptions.en', 'x');

        $component->set('form.name', '')->call('save')->assertHasErrors(['form.name']);
        $component->set('form.name', str_repeat('a', 256))->call('save')->assertHasErrors(['form.name']);
        $component->set('form.name', 'Taken')->call('save')->assertHasErrors(['form.name']);
        $component->set('form.name', 'TAKEN!')->call('save')->assertHasErrors(['form.name']);
        $component->set('form.name', '!!!')->call('save')->assertHasErrors(['form.name']);
        $this->assertSame(1, Product::query()->count());
    }

    public function test_urls_must_be_https_and_links_are_validated(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', 'Linked')
            ->set('form.descriptions.en', 'x');

        $component->set('form.documentSources.brochure', 'url');
        $component->set('form.documentUrls.brochure', 'http://example.com')->call('save')->assertHasErrors(['form.documentUrls.brochure']);
        $component->set('form.documentUrls.brochure', 'javascript:alert(1)')->call('save')->assertHasErrors(['form.documentUrls.brochure']);
        $component->set('form.documentUrls.brochure', '')->call('save')->assertHasErrors(['form.documentUrls.brochure']);
        $component->set('form.documentSources.brochure', '')->set('form.videoSource', 'url')->set('form.videoUrl', 'not a url')->call('save')->assertHasErrors(['form.videoUrl']);
        $component->set('form.videoSource', '')->call('addLink')->set('form.links.0.label', 'Shop')->call('save')->assertHasErrors(['form.links.0.url']);
        $component->set('form.links.0.label', '')->set('form.links.0.url', 'https://x.test')->call('save')->assertHasErrors(['form.links.0.label']);
        $component->set('form.links.0.label', 'Shop')->set('form.links.0.url', 'http://x.test')->call('save')->assertHasErrors(['form.links.0.url']);
        $this->assertSame(0, Product::query()->count());
    }

    public function test_the_number_of_links_and_the_text_lengths_are_limited(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', 'Limits')
            ->set('form.descriptions.en', str_repeat('a', 2001));

        $component->call('save')->assertHasErrors(['form.descriptions.en']);

        $component->set('form.descriptions.en', 'ok');
        for ($i = 0; $i < 12; $i++) {
            $component->call('addLink');
        }
        $this->assertCount(10, $component->get('form.links'));

        $component->set('form.price', '-1')->call('save')->assertHasErrors(['form.price']);
        $component->set('form.price', '12.5')->call('save')->assertHasErrors(['form.price']);
    }

    public function test_each_document_must_be_a_pdf_within_the_size_limit(): void
    {
        Storage::fake('public');
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class);

        foreach (Product::DOCUMENTS as $kind) {
            $component->set("form.documentSources.{$kind}", 'file');
            $component->set("form.documentFiles.{$kind}", UploadedFile::fake()->create('big.pdf', 6000, 'application/pdf'))->assertHasErrors(["form.documentFiles.{$kind}"]);
            $component->set("form.documentFiles.{$kind}", UploadedFile::fake()->create('sheet.txt', 10, 'text/plain'))->assertHasErrors(["form.documentFiles.{$kind}"]);
            $component->set("form.documentFiles.{$kind}", UploadedFile::fake()->create('ok.pdf', 100, 'application/pdf'))->assertHasNoErrors(["form.documentFiles.{$kind}"]);
        }
    }

    public function test_choosing_a_file_source_without_a_file_is_refused(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', 'No file')
            ->set('form.descriptions.en', 'x')
            ->set('form.documentSources.msds', 'file')
            ->call('save')
            ->assertHasErrors(['form.documentFiles.msds']);

        $this->assertSame(0, Product::query()->count());
    }

    public function test_the_product_video_is_an_mp4_or_webm_within_the_limit_or_a_playable_link(): void
    {
        Storage::fake('public');
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.videoSource', 'file');

        $component->set('form.video', UploadedFile::fake()->create('big.mp4', 60000, 'video/mp4'))->assertHasErrors(['form.video']);
        $component->set('form.video', UploadedFile::fake()->create('clip.pdf', 10, 'application/pdf'))->assertHasErrors(['form.video']);
        $component->set('form.video', UploadedFile::fake()->create('ok.mp4', 100, 'video/mp4'))->assertHasNoErrors(['form.video']);

        $component->set('form.videoSource', 'url')->set('form.videoUrl', 'https://example.com/page')->call('save')->assertHasErrors(['form.videoUrl']);
        $component->set('form.videoUrl', 'https://cdn.example.com/clip.webm')->set('form.name', 'Clip')->set('form.descriptions.en', 'x')->call('save')->assertHasNoErrors();
        $this->assertSame('https://cdn.example.com/clip.webm', Product::query()->firstOrFail()->video_url);
    }

    public function test_an_uploaded_video_is_stored_and_plays_from_the_public_disk(): void
    {
        Storage::fake('public');

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class)
            ->set('form.name', 'Video')
            ->set('form.descriptions.en', 'x')
            ->set('form.videoSource', 'file')
            ->set('form.video', UploadedFile::fake()->create('clip.mp4', 100, 'video/mp4'))
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::query()->firstOrFail();
        $this->assertStringStartsWith('products/video/', (string) $product->video_path);
        $this->assertNull($product->video_url);
        Storage::disk('public')->assertExists((string) $product->video_path);
    }

    public function test_admin_edits_a_product_replaces_links_and_removes_an_emptied_language(): void
    {
        $product = Product::factory()->create(['name' => 'Old', 'slug' => 'old', 'price' => 5]);
        $product->translations()->create(['locale' => 'en', 'description' => 'English']);
        $product->translations()->create(['locale' => 'id', 'description' => 'Indonesia']);
        $product->links()->create(['label' => 'Old shop', 'url' => 'https://old.test', 'position' => 0]);

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['product' => $product])
            ->assertSet('form.name', 'Old')
            ->assertSet('form.price', '5')
            ->assertSet('form.links.0.label', 'Old shop')
            ->set('form.descriptions.id', '')
            ->set('form.price', '')
            ->set('form.links.0.label', 'New shop')
            ->set('form.isActive', false)
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh()->load(['translations', 'links']);
        $this->assertSame(['en'], $product->translations->pluck('locale')->all());
        $this->assertSame(['New shop'], $product->links->pluck('label')->all());
        $this->assertNull($product->price);
        $this->assertFalse($product->is_active);
    }

    public function test_editing_keeps_the_slug_and_the_own_name_is_not_a_duplicate(): void
    {
        $product = Product::factory()->create(['name' => 'Alpha', 'slug' => 'custom-slug']);
        $product->translations()->create(['locale' => 'en', 'description' => 'x']);

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['product' => $product])
            ->set('form.name', 'Beta')
            ->call('save')->assertHasNoErrors();

        $this->assertSame('custom-slug', $product->refresh()->slug);
        $this->assertSame('Beta', $product->name);

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['product' => $product])
            ->call('save')->assertHasNoErrors();
    }

    public function test_a_new_file_replaces_the_old_one_and_none_removes_it(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        Storage::disk('public')->put('products/tds/old.pdf', 'old');
        $product = Product::factory()->create(['tds_path' => 'products/tds/old.pdf']);
        $product->translations()->create(['locale' => 'en', 'description' => 'x']);

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->set('form.documentFiles.tds', UploadedFile::fake()->create('new.pdf', 50, 'application/pdf'))
            ->call('save')->assertHasNoErrors();

        $product->refresh();
        Storage::disk('public')->assertMissing('products/tds/old.pdf');
        Storage::disk('public')->assertExists((string) $product->tds_path);
        $newPath = (string) $product->tds_path;

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->set('form.documentSources.tds', '')
            ->call('save')->assertHasNoErrors();

        $this->assertNull($product->refresh()->tds_path);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_the_request_switches_are_saved_without_touching_the_files_or_the_price(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/msds/a.pdf', 'a');
        $product = Product::factory()->create(['msds_path' => 'products/msds/a.pdf', 'coa_url' => 'https://example.com/coa.pdf', 'price' => 150000]);
        $product->translations()->create(['locale' => 'en', 'description' => 'x']);
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->assertSet('form.documentRequests.msds', false)
            ->assertSet('form.priceRequest', false)
            ->set('form.documentRequests.msds', true)
            ->set('form.documentRequests.coa', true)
            ->set('form.priceRequest', true)
            ->call('save')->assertHasNoErrors();

        $product->refresh();
        $this->assertTrue($product->msds_request);
        $this->assertTrue($product->coa_request);
        $this->assertFalse($product->tds_request);
        $this->assertTrue($product->price_request);
        $this->assertSame('products/msds/a.pdf', $product->msds_path);
        $this->assertSame('https://example.com/coa.pdf', $product->coa_url);
        $this->assertSame(150000, $product->price);
        Storage::disk('public')->assertExists('products/msds/a.pdf');

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->assertSet('form.documentRequests.msds', true)
            ->assertSet('form.priceRequest', true)
            ->set('form.documentRequests.msds', false)
            ->set('form.priceRequest', false)
            ->call('save')->assertHasNoErrors();

        $product->refresh();
        $this->assertFalse($product->msds_request);
        $this->assertFalse($product->price_request);
        $this->assertSame('products/msds/a.pdf', $product->msds_path);
        $this->assertSame(150000, $product->price);
    }

    public function test_saving_without_changes_keeps_the_files_and_links(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/msds/a.pdf', 'a');
        $product = Product::factory()->create(['msds_path' => 'products/msds/a.pdf', 'coa_url' => 'https://example.com/coa.pdf']);
        $product->translations()->create(['locale' => 'en', 'description' => 'x']);

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['product' => $product])
            ->assertSet('form.documentSources.msds', 'file')
            ->assertSet('form.documentSources.coa', 'url')
            ->call('save')->assertHasNoErrors();

        $product->refresh();
        $this->assertSame('products/msds/a.pdf', $product->msds_path);
        $this->assertSame('https://example.com/coa.pdf', $product->coa_url);
        Storage::disk('public')->assertExists('products/msds/a.pdf');
    }

    public function test_switching_a_document_from_a_file_to_a_link_deletes_the_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/brochure/a.pdf', 'a');
        $product = Product::factory()->create(['brochure_path' => 'products/brochure/a.pdf']);
        $product->translations()->create(['locale' => 'en', 'description' => 'x']);

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['product' => $product])
            ->set('form.documentSources.brochure', 'url')
            ->set('form.documentUrls.brochure', 'https://example.com/brochure.pdf')
            ->call('save')->assertHasNoErrors();

        $product->refresh();
        $this->assertNull($product->brochure_path);
        $this->assertSame('https://example.com/brochure.pdf', $product->brochure_url);
        Storage::disk('public')->assertMissing('products/brochure/a.pdf');
    }

    public function test_the_photo_is_stored_as_webp_replaced_and_removed(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.name', 'Photo')
            ->set('form.descriptions.en', 'x')
            ->set('form.image', UploadedFile::fake()->image('bottle.jpg', 1600, 800))
            ->call('save')->assertHasNoErrors();

        $product = Product::query()->firstOrFail();
        $first = (string) $product->image_path;
        $this->assertMatchesRegularExpression('#^products/images/[A-Za-z0-9]{40}\.webp$#', $first);
        Storage::disk('public')->assertExists($first);
        $size = getimagesizefromstring((string) Storage::disk('public')->get($first));
        $this->assertIsArray($size);
        $this->assertSame([1200, 600], [$size[0], $size[1]]);

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->set('form.image', UploadedFile::fake()->image('new.png', 400, 400))
            ->call('save')->assertHasNoErrors();

        $second = (string) $product->refresh()->image_path;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->call('save')->assertHasNoErrors();
        $this->assertSame($second, $product->refresh()->image_path);

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->set('form.removeImage', true)
            ->call('save')->assertHasNoErrors();
        $this->assertNull($product->refresh()->image_path);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_the_photo_must_be_an_image_within_the_size_limit(): void
    {
        Storage::fake('public');
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class);

        $component->set('form.image', UploadedFile::fake()->create('big.jpg', 3000, 'image/jpeg'))->assertHasErrors(['form.image']);
        $component->set('form.image', UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf'))->assertHasErrors(['form.image']);
        $component->set('form.image', UploadedFile::fake()->image('ok.webp', 300, 300))->assertHasNoErrors(['form.image']);
    }

    public function test_each_shop_link_is_on_by_default_and_can_be_turned_off_on_its_own(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.name', 'Shop')
            ->set('form.descriptions.en', 'x')
            ->call('addLink')
            ->assertSet('form.links.0.active', true)
            ->set('form.links.0.label', 'Tokopedia')
            ->set('form.links.0.url', 'https://tokopedia.com/shop')
            ->call('addLink')
            ->set('form.links.1.label', 'Shopee')
            ->set('form.links.1.url', 'https://shopee.co.id/shop')
            ->set('form.links.1.active', false)
            ->call('save')->assertHasNoErrors();

        $product = Product::query()->firstOrFail();
        $this->assertSame(['Tokopedia' => true, 'Shopee' => false], $product->links()->pluck('is_active', 'label')->all());

        Livewire::actingAs($admin)->test(Editor::class, ['product' => $product])
            ->assertSet('form.links.0.active', true)
            ->assertSet('form.links.1.active', false)
            ->set('form.links.0.active', false)
            ->set('form.links.1.active', true)
            ->call('save')->assertHasNoErrors();

        $this->assertSame(['Tokopedia' => false, 'Shopee' => true], $product->links()->pluck('is_active', 'label')->all());
    }

    public function test_the_list_searches_by_name_without_regard_to_case(): void
    {
        Product::factory()->create(['name' => 'Epclen 62', 'slug' => 'epclen-62']);
        Product::factory()->create(['name' => 'Jasco CA', 'slug' => 'jasco-ca']);

        Livewire::actingAs(User::factory()->admin()->create())->test(Index::class)
            ->set('search', 'EPCLEN')->assertSee('Epclen 62')->assertDontSee('Jasco CA');
    }

    public function test_the_list_is_paginated_and_the_query_count_stays_flat(): void
    {
        $admin = User::factory()->admin()->create();

        $count = function (int $rows) use ($admin): int {
            Product::query()->delete();
            Product::factory()->count($rows)->create()->each(
                fn (Product $product) => $product->translations()->create(['locale' => 'en', 'description' => 'x'])
            );

            DB::enableQueryLog();
            DB::flushQueryLog();
            $component = Livewire::actingAs($admin)->test(Index::class);
            $queries = count(DB::getQueryLog());
            DB::disableQueryLog();

            $this->assertCount(min($rows, 15), $component->viewData('products')->items());

            return $queries;
        };

        $this->assertSame($count(2), $count(20));
    }

    public function test_the_list_shows_how_many_steps_use_each_product(): void
    {
        $product = Product::factory()->create(['name' => 'Used Product']);
        $process = Process::factory()->create();

        foreach ([0, 1] as $position) {
            $process->steps()->create(['name' => 'Step '.$position, 'position' => $position])->products()->attach($product->id, ['position' => 0]);
        }

        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Index::class);

        $this->assertSame(2, (int) $component->viewData('products')->items()[0]->steps_count);
    }

    public function test_texts_exist_in_both_dashboard_languages(): void
    {
        $en = require lang_path('en/products.php');
        $id = require lang_path('id/products.php');

        $this->assertSame(array_keys($en), array_keys($id));
        $this->assertSame(array_keys($en['fields']), array_keys($id['fields']));
        $this->assertSame(array_keys($en['hints']), array_keys($id['hints']));
        $this->assertSame(array_keys($en['messages']), array_keys($id['messages']));
    }
}
