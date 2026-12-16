<?php

declare(strict_types=1);

namespace App\Livewire\HistoryTypes;

use App\Actions\HistoryTypes\SaveHistoryType;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\HistoryTypeForm;
use App\Models\HistoryType;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Editor extends Component
{
    use ClearsCorrectedErrors;

    #[Locked]
    public ?HistoryType $type = null;

    public HistoryTypeForm $form;

    public function mount(?HistoryType $type = null): void
    {
        if ($type?->exists) {
            $this->authorize('update', $type);
            $this->type = $type;
            $this->form->setType($type);
        } else {
            $this->authorize('create', HistoryType::class);
        }
    }

    public function save(SaveHistoryType $saveHistoryType): void
    {
        $this->type === null
            ? $this->authorize('create', HistoryType::class)
            : $this->authorize('update', $this->type);

        $this->form->normalize();
        $this->form->validate();

        $saveHistoryType->execute($this->type, $this->form->nameEn, $this->form->nameId);

        session()->flash('status', __($this->type === null ? 'history_types.messages.created' : 'history_types.messages.updated'));

        $this->redirectRoute('app.history-types.index');
    }

    public function render(): View
    {
        return view('livewire.history-types.editor')
            ->layout('components.dashboard.layout', [
                'title' => __($this->type === null ? 'history_types.create_title' : 'history_types.edit_title'),
            ]);
    }
}
