<?php

declare(strict_types=1);

namespace Tests\Feature\Histories;

use App\Livewire\Histories\Editor;
use App\Livewire\Histories\Index;
use App\Models\History;
use App\Models\HistoryFile;
use App\Models\HistoryType;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Services\Dashboard\DashboardMenu;
use Database\Seeders\HistoryTypeSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        $this->seed(HistoryTypeSeeder::class);
    }

    private function type(string $key): HistoryType
    {
        return HistoryType::query()->where('key', $key)->firstOrFail();
    }

    private function pdf(string $name = 'report.pdf', int $kilobytes = 20): UploadedFile
    {
        return UploadedFile::fake()->create($name, $kilobytes, 'application/pdf');
    }

    private function withFile(History $history, string $name = 'report.pdf'): HistoryFile
    {
        $path = 'histories/'.fake()->uuid().'.pdf';
        Storage::disk('local')->put($path, 'pdf-bytes');

        return $history->files()->create(['path' => $path, 'name' => $name, 'mime_type' => 'application/pdf', 'size' => 9]);
    }

    /**
     * Fills the form of a new record with the required fields.
     *
     * @param  Testable<Component>  $component
     * @return Testable<Component>
     */
    private function fill(Testable $component, ?User $owner = null): Testable
    {
        return $component
            ->set('form.customerId', (string) ($owner ?? User::factory()->customer()->create())->id)
            ->set('form.typeId', (string) $this->type('visit')->id)
            ->set('form.title', 'Plant visit')
            ->set('form.occurredAt', '2026-10-01');
    }

    public function test_access_by_role(): void
    {
        $history = History::factory()->create();

        $this->get('/app/customer-histories')->assertRedirect(route('app.login'));
        $this->get("/app/history-files/{$this->withFile($history)->id}")->assertRedirect(route('app.login'));

        foreach (['admin', 'staff'] as $role) {
            $user = User::factory()->{$role}()->create();
            $this->actingAs($user)->get('/app/customer-histories')->assertOk();
            $this->actingAs($user)->get("/app/customer-histories/{$history->id}")->assertOk();
            $this->actingAs($user)->get('/app/customer-histories/create')->assertOk();
        }

        foreach (['customer', 'distributor'] as $role) {
            $user = User::factory()->{$role}()->create();
            $this->actingAs($user)->get('/app/customer-histories')->assertForbidden();
            $this->actingAs($user)->get("/app/customer-histories/{$history->id}")->assertForbidden();
            $this->actingAs($user)->get('/app/customer-histories/create')->assertForbidden();
            $this->actingAs($user)->get("/app/customer-histories/{$history->id}/edit")->assertForbidden();
        }
    }

    public function test_the_policy_lets_staff_read_all_and_only_the_creator_or_admin_change(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $otherStaff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();
        $mine = History::factory()->create(['created_by' => $staff->id]);
        $orphan = History::factory()->create(['created_by' => null]);

        foreach ([$admin, $staff, $otherStaff] as $user) {
            $this->assertTrue(Gate::forUser($user)->allows('viewAny', History::class));
            $this->assertTrue(Gate::forUser($user)->allows('view', $mine));
            $this->assertTrue(Gate::forUser($user)->allows('create', History::class));
        }

        $this->assertFalse(Gate::forUser($customer)->allows('create', History::class));
        $this->assertFalse(Gate::forUser($customer)->allows('view', $mine));
        $this->assertTrue(Gate::forUser($customer)->allows('view', History::factory()->create(['customer_id' => $customer->id])));

        foreach (['update', 'delete'] as $ability) {
            $this->assertTrue(Gate::forUser($admin)->allows($ability, $mine));
            $this->assertTrue(Gate::forUser($admin)->allows($ability, $orphan));
            $this->assertTrue(Gate::forUser($staff)->allows($ability, $mine));
            $this->assertFalse(Gate::forUser($otherStaff)->allows($ability, $mine));
            $this->assertFalse(Gate::forUser($staff)->allows($ability, $orphan));
            $this->assertFalse(Gate::forUser($customer)->allows($ability, $mine));
        }
    }

    public function test_staff_creates_a_record_with_questions_links_and_is_its_author(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create();
        $service = Service::factory()->create();

        $component = Livewire::actingAs($staff)->test(Editor::class, ['kind' => 'customer']);
        $this->fill($component, $customer)
            ->set('form.typeId', (string) $this->type('product_shortcoming')->id)
            ->set('form.title', ' Coating peels off ')
            ->set('form.description', ' Seen during the visit ')
            ->set('form.productId', (string) $product->id)
            ->set('form.serviceId', (string) $service->id)
            ->call('addQuestion')
            ->set('form.questions.0.question', ' Since when? ')
            ->set('form.questions.0.answer', ' Two weeks ')
            ->call('addQuestion')
            ->set('form.questions.1.question', 'Which batch?')
            ->set('form.questions.1.answer', 'B-12')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.customer-histories.index'));

        $history = History::query()->with('questions')->firstOrFail();
        $this->assertSame($customer->id, $history->customer_id);
        $this->assertSame($staff->id, $history->created_by);
        $this->assertSame($this->type('product_shortcoming')->id, $history->history_type_id);
        $this->assertSame('Coating peels off', $history->title);
        $this->assertSame('Seen during the visit', $history->description);
        $this->assertSame('2026-10-01', $history->occurred_at->toDateString());
        $this->assertSame($product->id, $history->product_id);
        $this->assertSame($service->id, $history->service_id);
        $this->assertSame([['Since when?', 'Two weeks'], ['Which batch?', 'B-12']], $history->questions->map(fn ($row) => [$row->question, $row->answer])->all());
    }

    public function test_questions_and_links_are_optional(): void
    {
        $this->fill(Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['kind' => 'distributor']), User::factory()->distributor()->create())
            ->call('save')->assertHasNoErrors()
            ->assertRedirect(route('app.distributor-histories.index'));

        $history = History::query()->withCount('questions')->firstOrFail();
        $this->assertSame(0, $history->questions_count);
        $this->assertNull($history->description);
        $this->assertNull($history->product_id);
        $this->assertNull($history->service_id);
    }

    public function test_the_fields_are_validated(): void
    {
        $component = Livewire::actingAs(User::factory()->staff()->create())->test(Editor::class, ['kind' => 'customer']);

        $component->set('form.occurredAt', '')->set('form.title', '')
            ->call('save')
            ->assertHasErrors(['form.customerId', 'form.title', 'form.occurredAt']);

        $this->fill($component)->set('form.typeId', '999999')->call('save')->assertHasErrors(['form.typeId']);
        $this->fill($component)->set('form.typeId', '')->call('save')->assertHasErrors(['form.typeId']);
        $this->fill($component)->set('form.occurredAt', now()->addDay()->toDateString())->call('save')->assertHasErrors(['form.occurredAt']);
        $this->fill($component)->set('form.title', str_repeat('a', 256))->call('save')->assertHasErrors(['form.title']);
        $this->fill($component)->set('form.description', str_repeat('a', 5001))->call('save')->assertHasErrors(['form.description']);
        $this->fill($component)->set('form.productId', '999999')->call('save')->assertHasErrors(['form.productId']);
        $this->fill($component)->set('form.serviceId', '999999')->call('save')->assertHasErrors(['form.serviceId']);

        $this->assertSame(0, History::query()->count());
    }

    public function test_each_question_needs_both_the_question_and_the_answer(): void
    {
        $component = $this->fill(Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['kind' => 'customer']))
            ->call('addQuestion');

        $component->call('save')->assertHasErrors(['form.questions.0.question', 'form.questions.0.answer']);
        $component->set('form.questions.0.question', 'Q')->call('save')->assertHasErrors(['form.questions.0.answer']);
        $component->set('form.questions.0.answer', str_repeat('a', 5001))->call('save')->assertHasErrors(['form.questions.0.answer']);
        $component->call('removeQuestion', 0)->call('save')->assertHasNoErrors();
    }

    public function test_questions_cannot_exceed_the_maximum(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['kind' => 'customer']);

        for ($i = 0; $i < History::MAX_QUESTIONS + 5; $i++) {
            $component->call('addQuestion');
        }

        $this->assertCount(History::MAX_QUESTIONS, $component->get('form.questions'));
    }

    public function test_the_owner_must_have_the_role_of_the_page(): void
    {
        $admin = User::factory()->admin()->create();
        $customerPage = Livewire::actingAs($admin)->test(Editor::class, ['kind' => 'customer']);
        $distributorPage = Livewire::actingAs($admin)->test(Editor::class, ['kind' => 'distributor']);

        foreach ([User::factory()->staff()->create()->id, User::factory()->admin()->create()->id, User::factory()->distributor()->create()->id, 999999] as $id) {
            $this->fill($customerPage)->set('form.customerId', (string) $id)->call('save')->assertHasErrors(['form.customerId']);
        }

        $this->fill($distributorPage)->set('form.customerId', (string) User::factory()->customer()->create()->id)->call('save')->assertHasErrors(['form.customerId']);

        $this->assertSame(0, History::query()->count());
    }

    public function test_customer_and_distributor_histories_are_on_separate_pages(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create(['name' => 'Cara Customer']);
        $distributor = User::factory()->distributor()->create(['name' => 'Dion Distributor']);
        $forCustomer = History::factory()->create(['customer_id' => $customer->id]);
        $forDistributor = History::factory()->create(['customer_id' => $distributor->id]);

        $this->actingAs($staff)->get('/app/customer-histories')->assertOk()->assertSeeText('Cara Customer')->assertDontSeeText('Dion Distributor');
        $this->actingAs($staff)->get('/app/distributor-histories')->assertOk()->assertSeeText('Dion Distributor')->assertDontSeeText('Cara Customer');

        $this->actingAs($staff)->get("/app/customer-histories/{$forCustomer->id}")->assertOk();
        $this->actingAs($staff)->get("/app/distributor-histories/{$forDistributor->id}")->assertOk();
        $this->actingAs($staff)->get("/app/customer-histories/{$forDistributor->id}")->assertNotFound();
        $this->actingAs($staff)->get("/app/distributor-histories/{$forCustomer->id}")->assertNotFound();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get("/app/customer-histories/{$forDistributor->id}/edit")->assertNotFound();
        $this->actingAs($admin)->get("/app/distributor-histories/{$forDistributor->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/app/histories')->assertNotFound();
    }

    public function test_editing_replaces_the_questions_and_keeps_the_author(): void
    {
        $staff = User::factory()->staff()->create();
        $history = History::factory()->create(['created_by' => $staff->id]);
        $history->questions()->create(['question' => 'Old?', 'answer' => 'Old.']);
        $owner = User::factory()->customer()->create();

        Livewire::actingAs($staff)->test(Editor::class, ['kind' => 'customer', 'history' => $history])
            ->assertSet('form.questions.0.question', 'Old?')
            ->set('form.questions.0.question', 'New?')
            ->set('form.questions.0.answer', 'New.')
            ->set('form.customerId', (string) $owner->id)
            ->set('form.typeId', (string) $this->type('other')->id)
            ->call('save')->assertHasNoErrors();

        $history->refresh()->load('questions');
        $this->assertSame($owner->id, $history->customer_id);
        $this->assertSame($staff->id, $history->created_by);
        $this->assertSame($this->type('other')->id, $history->history_type_id);
        $this->assertSame([['New?', 'New.']], $history->questions->map(fn ($row) => [$row->question, $row->answer])->all());
    }

    public function test_staff_edits_only_their_own_records_and_the_admin_edits_any(): void
    {
        $staff = User::factory()->staff()->create();
        $admin = User::factory()->admin()->create();
        $own = History::factory()->create(['created_by' => $staff->id]);
        $others = History::factory()->create(['created_by' => User::factory()->staff()->create()->id]);
        $orphan = History::factory()->create(['created_by' => null]);

        $this->actingAs($staff)->get("/app/customer-histories/{$own->id}/edit")->assertOk();
        $this->actingAs($staff)->get("/app/customer-histories/{$others->id}/edit")->assertForbidden();
        $this->actingAs($staff)->get("/app/customer-histories/{$orphan->id}/edit")->assertForbidden();
        $this->actingAs($staff)->get("/app/customer-histories/{$others->id}")->assertOk();

        $this->actingAs($admin)->get("/app/customer-histories/{$others->id}/edit")->assertOk();
        $this->actingAs($admin)->get("/app/customer-histories/{$orphan->id}/edit")->assertOk();

        Livewire::actingAs($staff)->test(Editor::class, ['kind' => 'customer', 'history' => $others])->assertForbidden();
    }

    public function test_staff_deletes_only_their_own_records_and_the_files_go_with_them(): void
    {
        $staff = User::factory()->staff()->create();
        $own = History::factory()->create(['created_by' => $staff->id]);
        $file = $this->withFile($own);
        $others = History::factory()->create(['created_by' => User::factory()->staff()->create()->id]);
        $othersFile = $this->withFile($others);

        Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer'])->call('delete', $others->id)->assertForbidden();
        $this->assertModelExists($others);
        Storage::disk('local')->assertExists($othersFile->path);

        Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer'])->call('delete', $own->id)->assertOk();
        $this->assertModelMissing($own);
        $this->assertDatabaseMissing('history_files', ['id' => $file->id]);
        Storage::disk('local')->assertMissing($file->path);

        Livewire::actingAs(User::factory()->admin()->create())->test(Index::class, ['kind' => 'customer'])->call('delete', $others->id);
        $this->assertModelMissing($others);
        Storage::disk('local')->assertMissing($othersFile->path);
    }

    public function test_files_of_every_supported_kind_are_stored_privately_with_random_names(): void
    {
        $uploads = [
            $this->pdf('secret-report.pdf'),
            UploadedFile::fake()->image('photo.png'),
            UploadedFile::fake()->create('letter.docx', 20, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            UploadedFile::fake()->create('sheet.xlsx', 20, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
            UploadedFile::fake()->create('visit.mp4', 20, 'video/mp4'),
        ];

        $this->fill(Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['kind' => 'customer']))
            ->set('uploads', $uploads)->assertHasNoErrors()
            ->call('save')->assertHasNoErrors();

        $history = History::query()->with('files')->firstOrFail();
        $this->assertCount(5, $history->files);

        foreach ($history->files as $file) {
            $this->assertStringStartsWith('histories/', $file->path);
            $this->assertStringNotContainsString('secret-report', $file->path);
            Storage::disk('local')->assertExists($file->path);
        }

        $this->assertSame(['secret-report.pdf', 'photo.png', 'letter.docx', 'sheet.xlsx', 'visit.mp4'], $history->files->pluck('name')->all());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_file_type_and_size_are_checked(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['kind' => 'customer']);

        $component->set('uploads', [UploadedFile::fake()->create('script.php', 1, 'text/x-php')])->assertHasErrors(['uploads.0']);
        $component->set('uploads', [UploadedFile::fake()->create('program.exe', 1, 'application/x-msdownload')])->assertHasErrors(['uploads.0']);

        // Documents and images stop at 10 MB, videos go up to 50 MB.
        $component->set('uploads', [$this->pdf('big.pdf', 10241)])->assertHasErrors(['uploads.0']);
        $component->set('uploads', [$this->pdf('ok.pdf', 10240)])->assertHasNoErrors();
        $component->set('uploads', [UploadedFile::fake()->create('clip.mp4', 51201, 'video/mp4')])->assertHasErrors(['uploads.0']);
        $component->set('uploads', [UploadedFile::fake()->create('clip.mp4', 51200, 'video/mp4')])->assertHasNoErrors();
    }

    public function test_at_most_ten_files_per_record_counting_saved_ones(): void
    {
        $admin = User::factory()->admin()->create();
        $component = Livewire::actingAs($admin)->test(Editor::class, ['kind' => 'customer']);

        $component->set('uploads', array_map(fn (int $i) => $this->pdf("f{$i}.pdf"), range(1, 11)))->assertHasErrors(['form.files']);
        $this->assertCount(0, $component->get('form.files'));

        $component->set('uploads', array_map(fn (int $i) => $this->pdf("f{$i}.pdf"), range(1, 10)))->assertHasNoErrors();
        $this->assertCount(10, $component->get('form.files'));

        $history = History::factory()->create(['created_by' => $admin->id]);
        $saved = $this->withFile($history);
        $this->withFile($history);

        $edit = Livewire::actingAs($admin)->test(Editor::class, ['kind' => 'customer', 'history' => $history]);
        $edit->set('uploads', array_map(fn (int $i) => $this->pdf("n{$i}.pdf"), range(1, 9)))->assertHasErrors(['form.files']);

        $edit->call('toggleRemoveFile', $saved->id)
            ->set('uploads', array_map(fn (int $i) => $this->pdf("n{$i}.pdf"), range(1, 9)))->assertHasNoErrors();
    }

    public function test_removing_a_file_deletes_it_from_the_disk_and_ignores_files_of_other_records(): void
    {
        $admin = User::factory()->admin()->create();
        $history = History::factory()->create(['created_by' => $admin->id]);
        $mine = $this->withFile($history);
        $kept = $this->withFile($history);
        $foreign = $this->withFile(History::factory()->create());

        $component = Livewire::actingAs($admin)->test(Editor::class, ['kind' => 'customer', 'history' => $history])
            ->call('toggleRemoveFile', $kept->id)->call('toggleRemoveFile', $kept->id)
            ->assertSet('form.removedFileIds', [])
            ->call('toggleRemoveFile', $mine->id)
            ->call('toggleRemoveFile', $foreign->id)
            ->call('save')->assertHasNoErrors();

        $this->assertDatabaseMissing('history_files', ['id' => $mine->id]);
        Storage::disk('local')->assertMissing($mine->path);
        $this->assertDatabaseHas('history_files', ['id' => $kept->id]);
        $this->assertDatabaseHas('history_files', ['id' => $foreign->id]);
        Storage::disk('local')->assertExists($foreign->path);
        $component->assertRedirect(route('app.customer-histories.index'));
    }

    public function test_the_show_page_lists_the_details_questions_and_files(): void
    {
        $owner = User::factory()->customer()->create();
        $history = History::factory()->create([
            'customer_id' => $owner->id,
            'title' => 'Coating peels off',
            'description' => 'Seen during the visit',
            'history_type_id' => $this->type('product_shortcoming')->id,
            'product_id' => Product::factory()->create(['name' => 'Zinc Brightener'])->id,
        ]);
        $history->questions()->create(['question' => 'Since when?', 'answer' => 'Two weeks']);
        $file = $this->withFile($history, 'photo-report.pdf');

        $this->actingAs(User::factory()->staff()->create())->get("/app/customer-histories/{$history->id}")
            ->assertOk()
            ->assertSeeText($owner->name)
            ->assertSeeText('Coating peels off')
            ->assertSeeText('Seen during the visit')
            ->assertSeeText('Product shortcoming')
            ->assertSeeText('Zinc Brightener')
            ->assertSeeText('Since when?')
            ->assertSeeText('Two weeks')
            ->assertSeeText('photo-report.pdf')
            ->assertSee(route('app.history-files.show', $file), false);
    }

    public function test_files_are_downloaded_by_admin_and_staff_only(): void
    {
        $file = $this->withFile(History::factory()->create(), 'report.pdf');

        foreach (['admin', 'staff'] as $role) {
            $response = $this->actingAs(User::factory()->{$role}()->create())->get("/app/history-files/{$file->id}");
            $response->assertOk()->assertDownload('report.pdf');
            $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        }

        $this->actingAs(User::factory()->customer()->create())->get("/app/history-files/{$file->id}")->assertForbidden();
        $this->actingAs(User::factory()->staff()->create())->get('/app/history-files/999999')->assertNotFound();
    }

    public function test_search_filters_and_order(): void
    {
        $staff = User::factory()->staff()->create();
        $alice = User::factory()->customer()->create(['name' => 'Alice Plating']);
        $bob = User::factory()->customer()->create(['name' => 'Bob Supply']);
        $old = History::factory()->create(['customer_id' => $alice->id, 'title' => 'Annual visit', 'occurred_at' => '2026-01-01', 'history_type_id' => $this->type('visit')->id]);
        $new = History::factory()->create(['customer_id' => $bob->id, 'title' => 'Peeling coat', 'description' => 'Zinc layer', 'occurred_at' => '2026-06-01', 'history_type_id' => $this->type('product_shortcoming')->id]);

        $ids = fn ($component) => $component->viewData('histories')->pluck('id')->all();
        $list = fn () => Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer']);

        $this->assertSame([$new->id, $old->id], $ids($list()));
        $this->assertSame([$old->id], $ids($list()->set('search', 'ANNUAL')));
        $this->assertSame([$new->id], $ids($list()->set('search', 'zinc')));
        $this->assertSame([$old->id], $ids($list()->set('search', 'alice')));
        $this->assertSame([$new->id], $ids($list()->set('customer', (string) $bob->id)));
        $this->assertSame([$new->id], $ids($list()->set('type', (string) $this->type('product_shortcoming')->id)));
        $unknownType = $ids($list()->set('type', 'nonsense'));
        sort($unknownType);
        $this->assertSame([$old->id, $new->id], $unknownType);
        $this->assertSame([], $ids($list()->set('search', 'nothing')));
    }

    public function test_deleting_a_product_or_service_keeps_the_record(): void
    {
        $product = Product::factory()->create();
        $service = Service::factory()->create();
        $history = History::factory()->create(['product_id' => $product->id, 'service_id' => $service->id]);

        $product->delete();
        $service->delete();

        $history->refresh();
        $this->assertNull($history->product_id);
        $this->assertNull($history->service_id);
        $this->actingAs(User::factory()->admin()->create())->get("/app/customer-histories/{$history->id}")->assertOk();
    }

    public function test_the_list_query_count_does_not_grow_with_rows(): void
    {
        $staff = User::factory()->staff()->create();
        $make = function (int $count) use ($staff): void {
            History::factory()->count($count)->create(['created_by' => $staff->id])->each(function (History $history): void {
                $history->questions()->create(['question' => 'Q', 'answer' => 'A']);
                $this->withFile($history);
            });
        };

        $make(2);
        DB::enableQueryLog();
        Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer']);
        $few = count(DB::getQueryLog());

        $make(8);
        DB::flushQueryLog();
        Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer']);

        $this->assertSame($few, count(DB::getQueryLog()));
    }

    public function test_customers_and_distributors_only_read_their_own_histories(): void
    {
        $this->get('/customer/histories')->assertRedirect(route('portal.login'));

        foreach (['customer', 'distributor'] as $role) {
            $owner = User::factory()->{$role}()->create();
            $own = History::factory()->create(['customer_id' => $owner->id, 'title' => 'OWN-1', 'created_by' => User::factory()->staff()->create(['name' => 'Secret Staffer'])->id]);
            $own->questions()->create(['question' => 'Own question', 'answer' => 'Own answer']);
            $file = $this->withFile($own, 'own-report.pdf');
            $other = History::factory()->create(['customer_id' => User::factory()->{$role}()->create()->id, 'title' => 'OTHER-1']);
            $otherFile = $this->withFile($other);

            $this->actingAs($owner)->get("/{$role}/histories")->assertOk()->assertSeeText('OWN-1')->assertDontSeeText('OTHER-1')->assertDontSeeText('Secret Staffer');
            $this->actingAs($owner)->get("/{$role}/histories/{$own->id}")->assertOk()->assertSeeText('Own question')->assertSeeText('Own answer')->assertSeeText('own-report.pdf')->assertDontSeeText('Secret Staffer')
                ->assertSee(route("{$role}.history-files.show", $file), false)->assertDontSee('/edit', false);
            $this->actingAs($owner)->get("/{$role}/histories/{$other->id}")->assertNotFound();

            $this->actingAs($owner)->get("/{$role}/history-files/{$file->id}")->assertOk()->assertDownload('own-report.pdf');
            $this->actingAs($owner)->get("/{$role}/history-files/{$otherFile->id}")->assertNotFound();

            $this->actingAs($owner)->get('/app/customer-histories')->assertForbidden();
            $this->actingAs($owner)->get('/app/history-files/'.$file->id)->assertForbidden();
            Livewire::actingAs($owner)->test(Index::class)->assertSeeText('OWN-1')->assertDontSeeText('OTHER-1')->set('customer', (string) $other->customer_id)->assertSeeText('OWN-1')->assertDontSeeText('OTHER-1');
        }

        $this->actingAs(User::factory()->customer()->create())->get('/distributor/histories')->assertForbidden();
        $this->actingAs(User::factory()->staff()->create())->get('/customer/histories')->assertForbidden();
    }

    public function test_an_account_cannot_change_or_delete_records(): void
    {
        $owner = User::factory()->customer()->create();
        $own = History::factory()->create(['customer_id' => $owner->id]);

        $this->actingAs($owner)->get('/app/customer-histories/create')->assertForbidden();
        $this->actingAs($owner)->get("/app/customer-histories/{$own->id}/edit")->assertForbidden();
        Livewire::actingAs($owner)->test(Index::class)->call('delete', $own->id)->assertForbidden();
        $this->assertModelExists($own);
    }

    public function test_the_account_list_query_count_does_not_grow_with_rows(): void
    {
        $owner = User::factory()->customer()->create();
        $make = function (int $count) use ($owner): void {
            History::factory()->count($count)->create(['customer_id' => $owner->id])->each(function (History $history): void {
                $history->questions()->create(['question' => 'Q', 'answer' => 'A']);
                $this->withFile($history);
            });
        };

        $make(2);
        DB::enableQueryLog();
        Livewire::actingAs($owner)->test(Index::class);
        $few = count(DB::getQueryLog());

        $make(8);
        DB::flushQueryLog();
        Livewire::actingAs($owner)->test(Index::class);

        $this->assertSame($few, count(DB::getQueryLog()));
    }

    public function test_the_menu_links_both_pages_for_admin_and_staff_only(): void
    {
        $menu = new DashboardMenu;

        foreach (['app.customer-histories.index', 'app.distributor-histories.index'] as $route) {
            $this->assertContains($route, array_column($menu->forUser(User::factory()->admin()->create()), 'route'));
            $this->assertContains($route, array_column($menu->forUser(User::factory()->staff()->create()), 'route'));
            $this->assertNotContains($route, array_column($menu->forUser(User::factory()->customer()->create()), 'route'));
            $this->assertNotContains($route, array_column($menu->forUser(User::factory()->distributor()->create()), 'route'));
        }

        $this->assertContains('customer.histories.index', array_column($menu->forUser(User::factory()->customer()->create()), 'route'));
        $this->assertContains('distributor.histories.index', array_column($menu->forUser(User::factory()->distributor()->create()), 'route'));
    }

    public function test_the_texts_exist_in_both_dashboard_languages(): void
    {
        $en = require lang_path('en/histories.php');
        $id = require lang_path('id/histories.php');

        $this->assertSame(array_keys($en), array_keys($id));
        foreach (['fields', 'hints', 'messages'] as $group) {
            $this->assertSame(array_keys($en[$group]), array_keys($id[$group]));
        }
        $this->assertSame(array_keys($en['kinds']['customer']), array_keys($id['kinds']['customer']));
        $this->assertSame(array_keys($en['kinds']['customer']), array_keys($en['kinds']['distributor']));

        foreach (['en', 'id'] as $locale) {
            $nav = (require lang_path("{$locale}/dashboard.php"))['nav'];

            foreach (['histories', 'customer_histories', 'distributor_histories'] as $key) {
                $this->assertArrayHasKey($key, $nav);
            }

            $this->assertArrayHasKey('histories', $nav['parents']);
        }

        app()->setLocale('id');
        $this->assertSame('Riwayat Customer', __('histories.kinds.customer.title'));
    }

    public function test_the_seeder_fills_the_master_types_and_can_run_again_without_overwriting(): void
    {
        $this->assertSame(['visit', 'product_shortcoming', 'other'], HistoryType::query()->orderBy('position')->pluck('key')->all());

        $this->type('visit')->update(['names' => ['en' => 'Site visit', 'id' => 'Kunjungan lapangan']]);
        $this->seed(HistoryTypeSeeder::class);

        $this->assertSame(3, HistoryType::query()->count());
        $this->assertSame('Site visit', $this->type('visit')->names['en']);
    }

    public function test_a_type_label_follows_the_language(): void
    {
        $type = $this->type('product_shortcoming');

        $this->assertSame('Product shortcoming', $type->label());

        app()->setLocale('id');

        $this->assertSame('Kekurangan produk', $this->type('product_shortcoming')->label());
    }

    public function test_a_type_label_falls_back_to_english_and_then_to_the_key(): void
    {
        app()->setLocale('ja');
        $english = HistoryType::factory()->create(['key' => 'only_english', 'names' => ['en' => 'Only English']]);
        $none = HistoryType::factory()->create(['key' => 'no_names', 'names' => []]);

        $this->assertSame('Only English', $english->label());
        $this->assertSame('no_names', $none->label());
    }

    public function test_the_form_needs_a_type_chosen_from_the_search_dropdown(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['kind' => 'customer'])
            ->assertSet('form.typeId', '');

        $this->fill($component)->set('form.typeId', '')->call('save')->assertHasErrors(['form.typeId']);
        $this->fill($component)->call('save')->assertHasNoErrors();

        $this->assertSame($this->type('visit')->id, History::query()->firstOrFail()->history_type_id);
    }

    public function test_the_list_is_filtered_by_the_chosen_type(): void
    {
        $staff = User::factory()->staff()->create();
        $visit = History::factory()->create(['history_type_id' => $this->type('visit')->id, 'title' => 'A visit']);
        $other = History::factory()->create(['history_type_id' => $this->type('other')->id, 'title' => 'Something else']);

        $ids = fn ($component) => $component->viewData('histories')->pluck('id')->all();

        $this->assertSame([$other->id], $ids(Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer'])->set('type', (string) $this->type('other')->id)));
        $this->assertSame([$visit->id], $ids(Livewire::actingAs($staff)->test(Index::class, ['kind' => 'customer'])->set('type', (string) $this->type('visit')->id)));
    }

    public function test_a_type_in_use_cannot_be_deleted(): void
    {
        History::factory()->create(['history_type_id' => $this->type('visit')->id]);

        $this->expectException(QueryException::class);

        $this->type('visit')->delete();
    }
}
