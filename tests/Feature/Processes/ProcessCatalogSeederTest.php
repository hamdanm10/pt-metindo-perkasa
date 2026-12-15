<?php

declare(strict_types=1);

namespace Tests\Feature\Processes;

use App\Enums\StepAnimation;
use App\Models\Process;
use App\Models\ProcessCategory;
use App\Models\ProcessStep;
use App\Models\Product;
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
