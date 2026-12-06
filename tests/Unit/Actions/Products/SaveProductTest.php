<?php

declare(strict_types=1);

namespace Tests\Unit\Actions\Products;

use App\Actions\Products\SaveProduct;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SaveProductTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{price: int|null, is_active: bool, links: list<array{label: string, url: string, is_active: bool}>, descriptions: array<string, string>}
     */
    private function data(): array
    {
        return [
            'price' => null,
            'is_active' => true,
            'links' => [['label' => 'A', 'url' => 'https://a.test', 'is_active' => true], ['label' => 'B', 'url' => 'https://b.test', 'is_active' => true]],
            'descriptions' => ['en' => 'English'],
        ];
    }

    public function test_it_creates_a_product_with_ordered_links_and_translations(): void
    {
        $product = app(SaveProduct::class)->execute(null, 'Epclen', 'epclen', $this->data());

        $this->assertTrue($product->exists);
        $this->assertSame(['A', 'B'], $product->links()->pluck('label')->all());
        $this->assertSame(['en'], $product->translations()->pluck('locale')->all());
    }

    public function test_it_updates_in_place_and_replaces_links_and_languages(): void
    {
        $action = app(SaveProduct::class);
        $product = $action->execute(null, 'Epclen', 'epclen', $this->data());

        $data = $this->data();
        $data['links'] = [['label' => 'C', 'url' => 'https://c.test', 'is_active' => true]];
        $data['descriptions'] = ['id' => 'Indonesia'];
        $again = $action->execute($product, 'Epclen 2', 'epclen', $data);

        $this->assertTrue($again->is($product));
        $this->assertSame(1, Product::query()->count());
        $this->assertSame(['C'], $product->links()->pluck('label')->all());
        $this->assertSame(['id'], $product->translations()->pluck('locale')->all());
    }

    public function test_a_file_or_a_link_replaces_what_the_kind_had_and_a_missing_kind_is_untouched(): void
    {
        Storage::fake('public');
        $action = app(SaveProduct::class);
        $none = ['file' => null, 'url' => null, 'remove' => false];

        $product = $action->execute(null, 'Epclen', 'epclen', $this->data(), [
            'msds' => ['file' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'), 'url' => null, 'remove' => false],
            'coa' => ['file' => null, 'url' => 'https://example.com/coa.pdf', 'remove' => false],
        ]);

        $this->assertMatchesRegularExpression('#^products/msds/[A-Za-z0-9]{40}\.pdf$#', (string) $product->msds_path);
        $this->assertNull($product->msds_url);
        $this->assertNull($product->coa_path);
        $this->assertSame('https://example.com/coa.pdf', $product->coa_url);
        $oldMsds = (string) $product->msds_path;

        $action->execute($product, 'Epclen', 'epclen', $this->data(), ['msds' => $none, 'coa' => $none]);
        $this->assertSame($oldMsds, $product->refresh()->msds_path);
        $this->assertSame('https://example.com/coa.pdf', $product->coa_url);

        $action->execute($product, 'Epclen', 'epclen', $this->data(), [
            'msds' => ['file' => null, 'url' => 'https://example.com/msds.pdf', 'remove' => false],
            'coa' => ['file' => null, 'url' => null, 'remove' => true],
        ]);

        $product->refresh();
        $this->assertNull($product->msds_path);
        $this->assertSame('https://example.com/msds.pdf', $product->msds_url);
        $this->assertNull($product->coa_url);
        Storage::disk('public')->assertMissing($oldMsds);
    }

    public function test_an_unknown_kind_is_ignored(): void
    {
        $product = app(SaveProduct::class)->execute(null, 'Epclen', 'epclen', $this->data(), [
            'price' => ['file' => null, 'url' => 'https://example.com', 'remove' => false],
        ]);

        $this->assertNull($product->price);
    }

    public function test_it_saves_whether_each_shop_link_is_shown(): void
    {
        $action = app(SaveProduct::class);
        $data = $this->data();
        $data['links'] = [
            ['label' => 'A', 'url' => 'https://a.test', 'is_active' => true],
            ['label' => 'B', 'url' => 'https://b.test', 'is_active' => false],
        ];

        $product = $action->execute(null, 'Epclen', 'epclen', $data);

        $this->assertSame([true, false], $product->links()->pluck('is_active')->all());
    }
}
