<?php

declare(strict_types=1);

namespace App\Livewire\HistoryTypes;

use App\Actions\HistoryTypes\DeleteHistoryType;
use App\Actions\HistoryTypes\MoveHistoryType;
use App\Models\HistoryType;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Index extends Component
{
    public function mount(): void
    {
        $this->authorize('viewAny', HistoryType::class);
    }

    public function move(MoveHistoryType $moveHistoryType, int $id, string $direction): void
    {
        $type = HistoryType::query()->findOrFail($id);

        $this->authorize('update', $type);

        $moveHistoryType->execute($type, $direction === 'up');
    }

    public function delete(DeleteHistoryType $deleteHistoryType, int $id): void
    {
        $type = HistoryType::query()->findOrFail($id);

        $this->authorize('delete', $type);

        if ($deleteHistoryType->execute($type)) {
            session()->now('status', __('history_types.messages.deleted'));
        } else {
            $this->addError('active', __('history_types.messages.in_use'));
        }
    }

    public function render(): View
    {
        $this->authorize('viewAny', HistoryType::class);

        return view('livewire.history-types.index', [
            'types' => HistoryType::query()->withCount('histories')->orderBy('position')->orderBy('id')->get(),
        ])->layout('components.dashboard.layout', ['title' => __('history_types.title')]);
    }
}
