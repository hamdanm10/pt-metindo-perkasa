<?php

declare(strict_types=1);

namespace App\Actions\Purchases;

use App\Enums\Role;
use App\Models\Purchase;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListPurchases
{
    /**
     * @param  User  $viewer  A customer or distributor only gets their own purchases; admin and staff get the purchases of one kind of buyer ($buyerRole), optionally for one account.
     * @param  string  $product  Part of a product name: only purchases with such a product in them. Matches the name saved on the row, so a deleted product is still found.
     * @param  string  $from  First purchase day (Y-m-d), inclusive. A value that is not a date is ignored.
     * @param  string  $to  Last purchase day (Y-m-d), inclusive. A value that is not a date is ignored.
     * @return LengthAwarePaginator<int, Purchase>
     */
    public function execute(User $viewer, ?Role $buyerRole, string $search, ?int $buyerId, string $product = '', string $from = '', string $to = ''): LengthAwarePaginator
    {
        $term = '%'.addcslashes(trim($search), '%_\\').'%';
        $productTerm = '%'.addcslashes(trim($product), '%_\\').'%';

        return Purchase::query()
            ->with(['buyer:id,name,role', 'creator:id,name'])
            ->withCount(['items', 'files'])
            ->when(trim($search) !== '', fn ($query) => $query->where(
                fn ($match) => $match->where('invoice_number', 'like', $term)
                    ->orWhereHas('buyer', fn ($buyer) => $buyer->where('name', 'like', $term)),
            ))
            ->when(! $viewer->role->usesStaffArea(), fn ($query) => $query->where('buyer_id', $viewer->id))
            ->when($viewer->role->usesStaffArea() ? $buyerRole : null, fn ($query, Role $role) => $query->whereHas('buyer', fn ($buyer) => $buyer->where('role', $role->value)))
            ->when($viewer->role->usesStaffArea() && $buyerId !== null, fn ($query) => $query->where('buyer_id', $buyerId))
            ->when(trim($product) !== '', fn ($query) => $query->whereHas('items', fn ($item) => $item->where('product_name', 'like', $productTerm)))
            ->when($this->isDate($from), fn ($query) => $query->whereDate('purchased_at', '>=', $from))
            ->when($this->isDate($to), fn ($query) => $query->whereDate('purchased_at', '<=', $to))
            ->orderByDesc('purchased_at')
            ->orderByDesc('id')
            ->paginate(15);
    }

    private function isDate(string $value): bool
    {
        return Carbon::canBeCreatedFromFormat($value, 'Y-m-d') === true;
    }
}
