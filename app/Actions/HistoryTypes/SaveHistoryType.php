<?php

declare(strict_types=1);

namespace App\Actions\HistoryTypes;

use App\Models\HistoryType;
use Illuminate\Support\Str;

/**
 * Saves a history type. A new one goes last in the list and gets its fixed `key` from the English name; the key stays
 * the same when the name changes later.
 */
class SaveHistoryType
{
    public function execute(?HistoryType $type, string $nameEn, string $nameId): HistoryType
    {
        if ($type === null) {
            $last = HistoryType::query()->max('position');

            $type = new HistoryType(['key' => $this->uniqueKey($nameEn), 'position' => is_numeric($last) ? (int) $last + 1 : 1]);
        }

        $type->fill(['names' => array_filter(['en' => $nameEn, 'id' => $nameId], fn (string $name): bool => $name !== '')])->save();

        return $type;
    }

    private function uniqueKey(string $name): string
    {
        $base = Str::slug($name, '_') ?: 'type';
        $key = $base;

        for ($i = 2; HistoryType::query()->where('key', $key)->exists(); $i++) {
            $key = $base.'_'.$i;
        }

        return $key;
    }
}
