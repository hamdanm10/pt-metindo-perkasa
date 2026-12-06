<?php

declare(strict_types=1);

namespace App\Livewire\Histories;

use App\Livewire\Concerns\ScopesHistoryKind;
use App\Models\History;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Show extends Component
{
    use ScopesHistoryKind;

    #[Locked]
    public History $history;

    public function mount(History $history, string $kind = ''): void
    {
        $this->setKind($kind);

        abort_unless($this->actor()->can('view', $history), 404);

        $this->history = $history->load(['customer:id,name,role', 'creator:id,name', 'type', 'product:id,name', 'service:id,name', 'questions', 'files']);

        abort_unless($this->ownerRole() === null || $this->history->customer?->role === $this->ownerRole(), 404);
    }

    public function render(): View
    {
        return view('livewire.histories.show', [
            'area' => $this->actor()->role->area(),
            'staffArea' => $this->actor()->role->usesStaffArea(),
            'kind' => $this->kind,
            'routes' => $this->routePrefix(),
            'canUpdate' => $this->actor()->can('update', $this->history),
        ])->layout('components.dashboard.layout', ['title' => __('histories.show_title')]);
    }
}
