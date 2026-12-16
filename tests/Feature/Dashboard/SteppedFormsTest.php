<?php

declare(strict_types=1);

namespace Tests\Feature\Dashboard;

use App\Livewire\Articles\Editor as ArticleEditor;
use App\Livewire\Histories\Editor as HistoryEditor;
use App\Livewire\Inquiries\Editor as InquiryEditor;
use App\Livewire\Products\Editor as ProductEditor;
use App\Livewire\Purchases\Editor as PurchaseEditor;
use App\Livewire\Services\Editor as ServiceEditor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Component;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SteppedFormsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{class-string<Component>, array<string, string>, int, string, array<string, int>, string}>
     */
    public static function forms(): array
    {
        return [
            'product' => [ProductEditor::class, [], 5, 'form.name', ['form.descriptions.id' => 2, 'form.videoUrl' => 3, 'form.links.0.url' => 4], 'product'],
            'history' => [HistoryEditor::class, ['kind' => 'customer'], 4, 'form.customerId', ['form.questions.0.answer' => 2, 'uploads.0' => 3], 'history'],
            'inquiry' => [InquiryEditor::class, ['kind' => 'customer'], 4, 'form.question', ['form.answer' => 2, 'form.images' => 3], 'inquiry'],
            'purchase' => [PurchaseEditor::class, ['kind' => 'customer'], 4, 'form.buyerId', ['form.items.0.quantity' => 2, 'form.files' => 3], 'purchase'],
            'article' => [ArticleEditor::class, [], 4, 'form.translations', ['form.translations.en.title' => 2, 'form.translations.en.meta_description' => 3], 'article'],
            'service' => [ServiceEditor::class, [], 3, 'form.name', ['form.translations.id.title' => 2], 'service'],
        ];
    }

    /**
     * @param  class-string<Component>  $editor
     * @param  array<string, string>  $parameters
     * @param  array<string, int>  $places
     */
    #[DataProvider('forms')]
    public function test_a_long_form_opens_the_section_of_each_field(string $editor, array $parameters, int $total, string $first, array $places, string $texts): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test($editor, $parameters)
            ->assertSet('section', 1)
            ->call('goToSection', 99)
            ->assertSet('section', $total);

        foreach ($places as $key => $section) {
            $component->call('goToError', $key)->assertSet('section', $section);
        }

        // A save that is refused goes back to the first mistake.
        $component->call('goToSection', $total)->call('save')->assertHasErrors([$first])->assertNotSet('section', $total);

        foreach (['en', 'id'] as $locale) {
            $sections = trans("forms.{$texts}", [], $locale);

            $this->assertIsArray($sections);
            $this->assertCount($total, $sections);
        }
    }
}
