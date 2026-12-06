<?php

declare(strict_types=1);

namespace App\Services\Lookup;

use App\Enums\Role;
use App\Models\HistoryType;
use App\Models\ProcessCategory;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Finds records for the searchable dropdown: a few at a time, never the whole table. The dropdown
 * asks for the first page of matches while the user types, so a long list does not have to load.
 *
 * @phpstan-type Item array{id: int, label: string, hint: string|null}
 */
class LookupSearch
{
    public const LIMIT = 20;

    public const SOURCES = ['customer', 'distributor', 'service', 'process_category', 'product', 'history_type'];

    /** Sources only the staff area may search: the accounts, and the product master data. */
    public const STAFF_SOURCES = ['customer', 'distributor', 'product'];

    /** Sources that list accounts: their names and emails are for the staff area only. */
    public const ACCOUNT_SOURCES = ['customer', 'distributor'];

    /**
     * @return array{items: list<Item>, more: bool}
     */
    public function search(string $source, string $term): array
    {
        $term = trim($term);
        $query = $this->query($source);

        if ($term !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';

            match (true) {
                in_array($source, self::ACCOUNT_SOURCES, true) => $query->where(fn (Builder $match) => $match->where('name', 'like', $like)->orWhere('email', 'like', $like)),
                // JSON text compares as binary, so it is given the table's collation to ignore the case like every other search.
                $source === 'history_type' => $query->whereRaw("(json_unquote(json_extract(names, '\$.en')) collate utf8mb4_unicode_ci like ? or json_unquote(json_extract(names, '\$.id')) collate utf8mb4_unicode_ci like ?)", [$like, $like]),
                default => $query->where('name', 'like', $like),
            };
        }

        // History types keep the order the admin gave them; the others are alphabetical.
        $source === 'history_type' ? $query->orderBy('position') : $query->orderBy('name');

        $rows = $query->orderBy('id')->limit(self::LIMIT + 1)->get();

        return [
            'items' => array_values($rows->take(self::LIMIT)->map(fn ($row): array => $this->item($source, $row))->all()),
            'more' => $rows->count() > self::LIMIT,
        ];
    }

    /**
     * The text to show for one chosen id, or null when it does not exist (or is not allowed here).
     */
    public function label(string $source, int $id): ?string
    {
        $row = $this->query($source)->whereKey($id)->first();

        return $row === null ? null : $this->item($source, $row)['label'];
    }

    /**
     * @return Builder<User>|Builder<Service>|Builder<ProcessCategory>|Builder<Product>|Builder<HistoryType>
     */
    private function query(string $source): Builder
    {
        return match ($source) {
            'customer' => User::query()->select(['id', 'name', 'email'])->where('role', Role::Customer),
            'distributor' => User::query()->select(['id', 'name', 'email'])->where('role', Role::Distributor),
            'service' => Service::query()->select(['id', 'name']),
            'process_category' => ProcessCategory::query()->select(['id', 'name']),
            'product' => Product::query()->select(['id', 'name']),
            'history_type' => HistoryType::query()->select(['id', 'key', 'names', 'position']),
            default => throw new \InvalidArgumentException("Unknown lookup source [{$source}]."),
        };
    }

    /**
     * @return Item
     */
    private function item(string $source, User|Service|ProcessCategory|Product|HistoryType $row): array
    {
        return [
            'id' => $row->id,
            'label' => $row instanceof HistoryType ? $row->label() : $row->name,
            'hint' => $row instanceof User ? $row->email : null,
        ];
    }
}
