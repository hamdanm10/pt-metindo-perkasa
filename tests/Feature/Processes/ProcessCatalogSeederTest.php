<?php

declare(strict_types=1);

namespace Tests\Feature\Processes;

use App\Enums\StepAnimation;
use App\Models\Process;
use App\Models\ProcessCategory;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Services\Processes\ProcessVideoLink;
use Database\Seeders\ProcessCatalogData;
use Database\Seeders\ProcessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProcessCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_loads_thirteen_categories_with_every_step_animated_and_translated(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);

        $this->assertSame(13, ProcessCategory::query()->count());
        $this->assertSame(13, Process::query()->count());
        $this->assertSame(count(ProcessCatalogData::products()), Product::query()->count());
        $this->assertSame(0, ProcessStep::query()->whereNull('animation')->count());
        $this->assertSame(0, Process::query()->whereDoesntHave('translations')->count());

        // Each step has a description in all five landing languages.
        foreach (ProcessStep::query()->withCount('translations')->get() as $step) {
            $this->assertSame(5, $step->translations_count, $step->name);
        }
    }

    public function test_every_product_has_sample_documents_a_video_shop_links_and_a_price(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);

        foreach (Product::query()->with('links')->get() as $product) {
            $this->assertNotNull($product->price, $product->name);
            $this->assertNotNull($product->msds_url, $product->name);
            $this->assertNotNull($product->tds_url, $product->name);
            $this->assertNotNull($product->coa_url, $product->name);
            $this->assertNull($product->msds_path, $product->name);
            $this->assertTrue((new ProcessVideoLink)->isPlayable((string) $product->video_url), $product->name);
            $this->assertGreaterThanOrEqual(1, $product->links->count(), $product->name);

            foreach ($product->links as $link) {
                $this->assertStringStartsWith('https://', $link->url);
                $this->assertTrue($link->is_active);
            }
        }

        $brand = Product::query()->where('slug', 'mp-clearfloc-10')->with('links')->firstOrFail();
        $this->assertNotNull($brand->brochure_url);
        $this->assertSame(['Tokopedia', 'Shopee'], $brand->links->pluck('label')->all());

        $chemical = Product::query()->where('slug', 'mp-ph-balance')->with('links')->firstOrFail();
        $this->assertNull($chemical->brochure_url);
        $this->assertSame(['Tokopedia'], $chemical->links->pluck('label')->all());
    }

    public function test_running_it_again_puts_an_edited_sample_back(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);
        Product::query()->where('slug', 'mp-clearfloc-10')->update(['tds_url' => 'https://example.org/changed.pdf']);
        $this->seed(ProcessCatalogSeeder::class);

        $this->assertSame('https://example.com/samples/mp-clearfloc-10/tds.pdf', Product::query()->where('slug', 'mp-clearfloc-10')->firstOrFail()->tds_url);
    }

    public function test_every_animation_used_by_the_data_exists_and_has_a_description(): void
    {
        $stations = ProcessCatalogData::stations();

        foreach (ProcessCatalogData::processes() as $process) {
            foreach ($process['steps'] as $step) {
                $this->assertNotNull(StepAnimation::tryFrom($step[1]), $process['name']);
                $this->assertArrayHasKey($step[1], $stations);
            }
        }

        foreach (StepAnimation::cases() as $animation) {
            $this->assertArrayHasKey($animation->value, $stations, 'No description for '.$animation->value);
            $this->assertSame(ProcessCatalogData::LOCALES, array_keys($stations[$animation->value]));
        }
    }

    public function test_running_it_again_changes_nothing(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);
        $steps = ProcessStep::query()->count();
        $this->seed(ProcessCatalogSeeder::class);

        $this->assertSame(13, Process::query()->count());
        $this->assertSame($steps, ProcessStep::query()->count());
        $this->assertSame(26, Product::query()->count());
    }

    public function test_the_landing_shows_a_seeded_process_with_its_animations(): void
    {
        Storage::fake('public');
        $this->withoutVite();
        $this->seed(ProcessCatalogSeeder::class);

        $category = ProcessCategory::query()->where('slug', 'zinc-process')->firstOrFail();
        $this->assertGreaterThan(0, $category->processes()->count());

        $this->get('/en/process/zinc-plating-with-passivation')->assertOk()
            ->assertSee('data-step-animation="plating_zinc"', false)
            ->assertSee('Zinc Plating Bath');
        $this->get('/id/process/color-anodizing')->assertOk()->assertSee('data-step-animation="anodizing"', false);
    }
}
