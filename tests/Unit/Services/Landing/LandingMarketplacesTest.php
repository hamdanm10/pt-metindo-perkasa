<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Landing;

use App\Models\LandingMarketplace;
use App\Services\Landing\LandingMarketplaces;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingMarketplacesTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_the_active_stores_in_order_with_their_host(): void
    {
        $shopee = LandingMarketplace::query()->create(['name' => 'Shopee', 'url' => 'https://shopee.co.id/metindo', 'color' => '#ee4d2d', 'position' => 0, 'is_active' => true]);
        $lazada = LandingMarketplace::query()->create(['name' => 'Lazada', 'url' => 'https://www.lazada.co.id', 'color' => '#0f146d', 'position' => 1, 'is_active' => true]);
        LandingMarketplace::query()->create(['name' => 'Off', 'url' => 'https://off.example.test', 'color' => '#000000', 'position' => 2, 'is_active' => false]);

        $this->assertSame([
            ['key' => "shopee-{$shopee->id}", 'name' => 'Shopee', 'url' => 'https://shopee.co.id/metindo', 'host' => 'shopee.co.id', 'color' => '#ee4d2d'],
            ['key' => "lazada-{$lazada->id}", 'name' => 'Lazada', 'url' => 'https://www.lazada.co.id', 'host' => 'lazada.co.id', 'color' => '#0f146d'],
        ], app(LandingMarketplaces::class)->all());
    }

    public function test_there_are_no_stores_until_the_admin_adds_one(): void
    {
        $this->assertSame([], app(LandingMarketplaces::class)->all());
    }

    public function test_it_skips_a_store_without_a_secure_link(): void
    {
        LandingMarketplace::query()->create(['name' => 'A', 'url' => 'javascript:alert(1)', 'color' => '#000000', 'position' => 0, 'is_active' => true]);
        LandingMarketplace::query()->create(['name' => 'B', 'url' => 'http://example.test', 'color' => '#000000', 'position' => 1, 'is_active' => true]);

        $this->assertSame([], app(LandingMarketplaces::class)->all());
    }
}
