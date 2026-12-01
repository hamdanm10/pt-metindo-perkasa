<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Landing;

use App\Services\Landing\LandingMarketplaces;
use Tests\TestCase;

class LandingMarketplacesTest extends TestCase
{
    public function test_it_lists_the_configured_stores_with_their_host(): void
    {
        config(['landing.marketplaces' => [
            ['key' => 'shopee', 'name' => 'Shopee', 'url' => 'https://shopee.co.id/metindo', 'color' => '#ee4d2d'],
            ['key' => 'lazada', 'name' => 'Lazada', 'url' => 'https://www.lazada.co.id', 'color' => '#0f146d'],
        ]]);

        $this->assertSame([
            ['key' => 'shopee', 'name' => 'Shopee', 'url' => 'https://shopee.co.id/metindo', 'host' => 'shopee.co.id', 'color' => '#ee4d2d'],
            ['key' => 'lazada', 'name' => 'Lazada', 'url' => 'https://www.lazada.co.id', 'host' => 'lazada.co.id', 'color' => '#0f146d'],
        ], app(LandingMarketplaces::class)->all());
    }

    public function test_the_default_stores_are_shopee_lazada_and_tokopedia(): void
    {
        $this->assertSame(['Shopee', 'Lazada', 'Tokopedia'], array_column(app(LandingMarketplaces::class)->all(), 'name'));
    }

    public function test_it_skips_a_store_without_a_secure_link(): void
    {
        config(['landing.marketplaces' => [
            ['key' => 'a', 'name' => 'A', 'url' => 'javascript:alert(1)', 'color' => '#000000'],
            ['key' => 'b', 'name' => 'B', 'url' => 'http://example.test', 'color' => '#000000'],
            ['key' => 'c', 'name' => 'C', 'color' => '#000000'],
        ]]);

        $this->assertSame([], app(LandingMarketplaces::class)->all());
    }
}
