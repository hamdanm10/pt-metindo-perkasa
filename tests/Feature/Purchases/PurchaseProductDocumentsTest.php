<?php

declare(strict_types=1);

namespace Tests\Feature\Purchases;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PurchaseProductDocumentsTest extends TestCase
{
    use RefreshDatabase;

    private function purchase(User $buyer, Product ...$products): Purchase
    {
        $purchase = Purchase::factory()->create(['buyer_id' => $buyer->id]);

        foreach ($products as $product) {
            $purchase->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => 2]);
        }

        return $purchase;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function product(array $attributes = []): Product
    {
        return Product::factory()->create($attributes + [
            'brochure_path' => 'products/brochure/b.pdf',
            'msds_path' => 'products/msds/m.pdf',
            'tds_url' => 'https://example.com/tds.pdf',
        ]);
    }

    public function test_a_customer_opens_the_documents_of_each_product_in_a_dialog(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->product(['name' => 'Epclen 62', 'slug' => 'epclen-62']);
        $purchase = $this->purchase($customer, $product);
        $itemId = $purchase->items()->firstOrFail()->id;

        $this->actingAs($customer)->get("/customer/purchases/{$purchase->id}")
            ->assertOk()
            ->assertSee('data-dialog-open="product-dialog-'.$itemId.'"', false)
            ->assertSee('<dialog id="product-dialog-'.$itemId.'"', false)
            ->assertSeeInOrder([__('purchases.product_dialog.documents.brochure', [], 'en'), __('purchases.product_dialog.documents.msds', [], 'en'), __('purchases.product_dialog.documents.tds', [], 'en'), __('purchases.product_dialog.documents.coa', [], 'en')])
            ->assertSee('/storage/products/brochure/b.pdf', false)
            ->assertSee('download="epclen-62-brochure.pdf"', false)
            ->assertSee('/storage/products/msds/m.pdf', false)
            ->assertSee('href="https://example.com/tds.pdf" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee(__('purchases.product_dialog.unavailable', [], 'en'));
    }

    public function test_a_document_with_request_to_admin_shows_the_request_link_instead_of_the_file(): void
    {
        $customer = User::factory()->customer()->create(['locale' => 'en']);
        $product = $this->product(['name' => 'Epclen 62', 'slug' => 'epclen-62', 'msds_request' => true]);
        $purchase = $this->purchase($customer, $product);

        $this->actingAs($customer)->get("/customer/purchases/{$purchase->id}")
            ->assertOk()
            ->assertSee('/storage/products/brochure/b.pdf', false)
            ->assertDontSee('/storage/products/msds/m.pdf', false)
            ->assertSee(__('purchases.product_dialog.request', [], 'en'))
            ->assertSee('href="'.route('landing.contact', ['locale' => 'en']).'"', false);

        $distributor = User::factory()->distributor()->create(['locale' => 'id']);
        $other = $this->purchase($distributor, $product);

        $this->actingAs($distributor)->get("/distributor/purchases/{$other->id}")
            ->assertOk()
            ->assertDontSee('/storage/products/msds/m.pdf', false)
            ->assertSee(__('purchases.product_dialog.request', [], 'id'))
            ->assertSee('href="'.route('landing.contact', ['locale' => 'id']).'"', false);
    }

    public function test_a_distributor_sees_them_too_and_the_text_follows_the_locale(): void
    {
        $distributor = User::factory()->distributor()->create(['locale' => 'id']);
        $purchase = $this->purchase($distributor, $this->product());

        $this->actingAs($distributor)->get("/distributor/purchases/{$purchase->id}")
            ->assertOk()
            ->assertSee('Berkas MSDS')
            ->assertSee('Berkas COA')
            ->assertSee('Tidak tersedia');
    }

    public function test_a_deleted_product_has_no_dialog_but_keeps_its_name(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->product();
        $purchase = $this->purchase($customer, $product);
        $name = $product->name;
        $product->delete();

        $this->actingAs($customer)->get("/customer/purchases/{$purchase->id}")
            ->assertOk()
            ->assertSee($name)
            ->assertDontSee('data-dialog-open', false)
            ->assertDontSee('<dialog id="product-dialog', false);
    }

    public function test_staff_and_admin_pages_do_not_get_the_dialog(): void
    {
        $customer = User::factory()->customer()->create();
        $purchase = $this->purchase($customer, $this->product());

        foreach ([User::factory()->admin()->create(), User::factory()->staff()->create()] as $actor) {
            $this->actingAs($actor)->get("/app/customer-purchases/{$purchase->id}")
                ->assertOk()
                ->assertDontSee('data-dialog-open', false)
                ->assertDontSee('<dialog id="product-dialog', false);
        }
    }

    public function test_another_buyer_still_cannot_open_the_purchase(): void
    {
        $purchase = $this->purchase(User::factory()->customer()->create(), $this->product());

        $this->actingAs(User::factory()->customer()->create())->get("/customer/purchases/{$purchase->id}")->assertNotFound();
    }

    public function test_the_query_count_does_not_grow_with_the_products(): void
    {
        $customer = User::factory()->customer()->create();
        $first = $this->purchase($customer, $this->product());
        $this->actingAs($customer);

        DB::enableQueryLog();
        $this->get("/customer/purchases/{$first->id}")->assertOk();
        $few = count(DB::getQueryLog());

        $many = $this->purchase($customer, ...array_map(fn (): Product => $this->product(), range(1, 8)));
        DB::flushQueryLog();
        $this->get("/customer/purchases/{$many->id}")->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
