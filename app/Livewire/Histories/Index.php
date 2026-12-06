<?php

declare(strict_types=1);

namespace App\Livewire\Histories;

use App\Actions\Histories\DeleteHistory;
use App\Actions\Histories\ListHistories;
use App\Livewire\Concerns\ScopesHistoryKind;
use App\Models\History;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use ScopesHistoryKind;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $customer = '';

    #[Url(except: '')]
    public string $type = '';

    public function mount(string $kind = ''): void
    {
        $this->setKind($kind);
        $this->authorize('viewAny', History::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCustomer(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    public function delete(DeleteHistory $deleteHistory, int $id): void
    {
        $history = History::query()->findOrFail($id);

        $this->authorize('delete', $history);

        $deleteHistory->execute($history);

        session()->now('status', __('histories.messages.deleted'));
    }

    public function render(ListHistories $listHistories): View
    {
        $this->authorize('viewAny', History::class);

        $actor = $this->actor();

        return view('livewire.histories.index', [
            'histories' => $listHistories->execute($actor, $this->ownerRole(), $this->search, ctype_digit($this->customer) ? (int) $this->customer : null, ctype_digit($this->type) ? (int) $this->type : null),
            'area' => $actor->role->area(),
            'kind' => $this->kind,
            'routes' => $this->routePrefix(),
            'canCreate' => $actor->can('create', History::class),
        ])->layout('components.dashboard.layout', ['title' => $this->kind === '' ? __('histories.title') : __("histories.kinds.{$this->kind}.title")]);
    }
}
