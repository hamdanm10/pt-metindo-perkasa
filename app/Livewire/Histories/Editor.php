<?php

declare(strict_types=1);

namespace App\Livewire\Histories;

use App\Actions\Histories\SaveHistory;
use App\Livewire\Concerns\HasFormSections;
use App\Livewire\Concerns\ResolvesActor;
use App\Livewire\Concerns\ScopesHistoryKind;
use App\Livewire\Forms\HistoryForm;
use App\Models\History;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Editor extends Component
{
    use HasFormSections;
    use ResolvesActor;
    use ScopesHistoryKind;
    use WithFileUploads;

    #[Locked]
    public ?History $history = null;

    public HistoryForm $form;

    /** @var list<TemporaryUploadedFile> */
    public array $uploads = [];

    public function mount(?History $history = null, string $kind = ''): void
    {
        $this->setKind($kind);

        if ($history?->exists) {
            $this->authorize('update', $history);
            $this->history = $history->load(['questions', 'files', 'customer:id,role']);
            abort_unless($this->history->customer?->role === $this->ownerRole(), 404);
        } else {
            $this->authorize('create', History::class);
        }

        $this->form->kind = $this->kind;
        $this->form->initialize($this->history);
    }

    public function addQuestion(): void
    {
        if (count($this->form->questions) < History::MAX_QUESTIONS) {
            $this->form->questions[] = $this->form->blankQuestion();
        }
    }

    public function removeQuestion(int $index): void
    {
        array_splice($this->form->questions, $index, 1);
    }

    /**
     * Files picked in the field are checked one by one and added to the ones already waiting.
     */
    public function updatedUploads(): void
    {
        try {
            $this->validate(['uploads.*' => HistoryForm::fileRules()], [], ['uploads.*' => __('histories.fields.file')]);
        } catch (ValidationException $exception) {
            $this->uploads = [];

            throw $exception;
        }

        if ($this->form->remainingFiles() + count($this->form->files) + count($this->uploads) > History::MAX_FILES) {
            $this->uploads = [];

            throw ValidationException::withMessages([
                'form.files' => __('histories.messages.too_many_files', ['max' => History::MAX_FILES]),
            ]);
        }

        $this->resetErrorBag('form.files');
        $this->form->files = [...$this->form->files, ...$this->uploads];
        $this->uploads = [];
    }

    public function removePending(int $index): void
    {
        array_splice($this->form->files, $index, 1);
        $this->resetErrorBag('form.files');
    }

    public function toggleRemoveFile(int $id): void
    {
        $this->form->removedFileIds = in_array($id, $this->form->removedFileIds, true)
            ? array_values(array_diff($this->form->removedFileIds, [$id]))
            : [...$this->form->removedFileIds, $id];
        $this->resetErrorBag('form.files');
    }

    public function save(SaveHistory $saveHistory): void
    {
        $this->history === null
            ? $this->authorize('create', History::class)
            : $this->authorize('update', $this->history);

        $this->checkBeforeSaving();

        $saveHistory->execute(
            $this->history,
            $this->actor(),
            [
                'customer_id' => (int) $this->form->customerId,
                'history_type_id' => (int) $this->form->typeId,
                'title' => $this->form->title,
                'description' => $this->form->description === '' ? null : $this->form->description,
                'occurred_at' => $this->form->occurredAt,
                'product_id' => $this->form->productId === '' ? null : (int) $this->form->productId,
                'service_id' => $this->form->serviceId === '' ? null : (int) $this->form->serviceId,
            ],
            array_map(fn (array $row): array => ['question' => $row['question'], 'answer' => $row['answer']], $this->form->questions),
            $this->form->files,
            $this->form->removedFileIds,
        );

        session()->flash('status', __($this->history === null ? 'histories.messages.created' : 'histories.messages.updated'));

        $this->redirectRoute($this->routePrefix().'.index');
    }

    protected function sectionCount(): int
    {
        return 4;
    }

    protected function sectionOf(string $key): int
    {
        return match (true) {
            (bool) preg_match('/^form\.(description|questions)/', $key) => 2,
            (bool) preg_match('/^(uploads|form\.files)/', $key) => 3,
            default => 1,
        };
    }

    protected function checkForm(): void
    {
        $this->form->kind = $this->kind;
        $this->form->normalize();
        $this->form->validate();
    }

    public function render(): View
    {
        return view('livewire.histories.editor', [
            'kind' => $this->kind,
            'routes' => $this->routePrefix(),
            'maxFiles' => History::MAX_FILES,
            'maxQuestions' => History::MAX_QUESTIONS,
        ])->layout('components.dashboard.layout', [
            'title' => __($this->history === null ? 'histories.create_title' : 'histories.edit_title'),
        ]);
    }
}
