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

    public function test_it_loads_the_ten_processes_with_every_step_animated_and_translated(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);

        $this->assertSame(4, ProcessCategory::query()->count());
        $this->assertSame(10, Process::query()->count());
        $this->assertSame(count(ProcessCatalogData::products()), Product::query()->count());
        $this->assertSame(0, ProcessStep::query()->whereNull('animation')->count());
        $this->assertSame(0, Process::query()->whereDoesntHave('translations')->count());

        // Each step has a description in all five landing languages.
        foreach (ProcessStep::query()->withCount('translations')->get() as $step) {
            $this->assertSame(5, $step->translations_count, $step->name);
        }
    }

    public function test_no_process_has_more_than_twenty_five_steps_and_a_run_of_rinses_is_one_step(): void
    {
        foreach (ProcessCatalogData::processes() as $process) {
            $this->assertLessThanOrEqual(25, count($process['steps']), $process['name']);

            // A step is [name, animation, ...]; both are plain strings.
            $steps = array_map(fn (array $step): array => ['name' => is_string($step[0]) ? $step[0] : '', 'animation' => is_string($step[1] ?? null) ? $step[1] : ''], $process['steps']);

            foreach ($steps as $position => $step) {
                $this->assertDoesNotMatchRegularExpression('/^Rinsing \d/', $step['name'], $process['name']);

                if (str_starts_with($step['animation'], 'rinse_') && isset($steps[$position + 1])) {
                    $this->assertStringStartsNotWith('rinse_', $steps[$position + 1]['animation'], $process['name'].': '.$step['name']);
                }
            }
        }
    }

    public function test_every_product_has_sample_documents_shop_links_and_a_price(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);

        foreach (Product::query()->with('links')->get() as $product) {
            $this->assertNotNull($product->price, $product->name);
            $this->assertNotNull($product->msds_url, $product->name);
            $this->assertNotNull($product->tds_url, $product->name);
            $this->assertNotNull($product->coa_url, $product->name);
            $this->assertNull($product->msds_path, $product->name);
            $this->assertGreaterThanOrEqual(1, $product->links->count(), $product->name);

            foreach ($product->links as $link) {
                $this->assertStringStartsWith('https://', $link->url);
                $this->assertTrue($link->is_active);
            }
        }

        $brand = Product::query()->where('slug', 'ck-800-rack')->with('links')->firstOrFail();
        $this->assertNotNull($brand->brochure_url);
        $this->assertTrue((new ProcessVideoLink)->isPlayable((string) $brand->video_url));
        $this->assertSame(['Tokopedia', 'Shopee'], $brand->links->pluck('label')->all());

        $chemical = Product::query()->where('slug', 'hydrochloric-acid-hcl')->with('links')->firstOrFail();
        $this->assertNull($chemical->brochure_url);
        $this->assertNull($chemical->video_url);
        $this->assertSame(['Tokopedia'], $chemical->links->pluck('label')->all());
    }

    public function test_running_it_again_puts_an_edited_sample_back(): void
    {
        Storage::fake('public');

        $this->seed(ProcessCatalogSeeder::class);
        Product::query()->where('slug', 'ck-800-rack')->update(['tds_url' => 'https://example.org/changed.pdf']);
        $this->seed(ProcessCatalogSeeder::class);

        $this->assertSame('https://example.com/samples/ck-800-rack/tds.pdf', Product::query()->where('slug', 'ck-800-rack')->firstOrFail()->tds_url);
    }

    public function test_every_animation_used_by_the_data_exists_and_has_a_description(): void
    {
        $stations = ProcessCatalogData::stations();

        foreach (ProcessCatalogData::processes() as $process) {
            foreach ($process['steps'] as $step) {
                $animation = is_string($step[1] ?? null) ? $step[1] : '';

                $this->assertNotNull(StepAnimation::tryFrom($animation), $process['name']);
                $this->assertArrayHasKey($animation, $stations);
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

        $this->assertSame(10, Process::query()->count());
        $this->assertSame($steps, ProcessStep::query()->count());
        $this->assertSame(18, Product::query()->count());
    }

    public function test_the_landing_shows_a_seeded_process_with_its_animations(): void
    {
        Storage::fake('public');
        $this->withoutVite();
        $this->seed(ProcessCatalogSeeder::class);

        $category = ProcessCategory::query()->where('slug', 'functional-plating')->firstOrFail();
        $this->assertGreaterThan(0, $category->processes()->count());

        $this->get('/en/process/zinc-plating')->assertOk()
            ->assertSee('data-step-animation="plating_zinc"', false)
            ->assertSee('Zinc Plating (Alkaline Base)');
        $this->get('/id/process/anodizing')->assertOk()->assertSee('data-step-animation="anodizing"', false);
    }
}
