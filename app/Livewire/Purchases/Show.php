<?php

declare(strict_types=1);

namespace App\Livewire\Purchases;

use App\Livewire\Concerns\ScopesPurchaseKind;
use App\Models\Purchase;
use App\Services\Products\ProductDocuments;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Show extends Component
{
    use ScopesPurchaseKind;

    #[Locked]
    public Purchase $purchase;

    public function mount(Purchase $purchase, string $kind = ''): void
    {
        $this->setKind($kind);

        abort_unless($this->actor()->can('view', $purchase), 404);

        $this->purchase = $purchase->load(['buyer:id,name,role', 'creator:id,name', 'items.product', 'files']);

        abort_unless($this->buyerRole() === null || $this->purchase->buyer?->role === $this->buyerRole(), 404);
    }

    public function render(ProductDocuments $documents): View
    {
        $staffArea = $this->actor()->role->usesStaffArea();

        $byItem = [];

        foreach ($staffArea ? [] : $this->purchase->items as $item) {
            if ($item->product !== null) {
                $byItem[$item->id] = $documents->of($item->product);
            }
        }

        return view('livewire.purchases.show', [
            'documents' => $byItem,
            'area' => $this->actor()->role->area(),
            'staffArea' => $staffArea,
            'kind' => $this->kind,
            'routes' => $this->routePrefix(),
            'canUpdate' => $this->actor()->can('update', $this->purchase),
        ])->layout('components.dashboard.layout', ['title' => __('purchases.show_title')]);
    }
}
