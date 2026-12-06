<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\HistoryType;
use Illuminate\Database\Seeder;

/**
 * The master list of history types. Safe to run again: a type that already exists (by key) is left as it is,
 * so names changed later in the database are not overwritten. Run it with
 * `php artisan db:seed --class=HistoryTypeSeeder`.
 */
class HistoryTypeSeeder extends Seeder
{
    /**
     * @var list<array{key: string, names: array{en: string, id: string}}>
     */
    private const TYPES = [
        ['key' => 'visit', 'names' => ['en' => 'Visit', 'id' => 'Kunjungan']],
        ['key' => 'product_shortcoming', 'names' => ['en' => 'Product shortcoming', 'id' => 'Kekurangan produk']],
        ['key' => 'other', 'names' => ['en' => 'Other', 'id' => 'Lainnya']],
    ];

    public function run(): void
    {
        foreach (self::TYPES as $position => $type) {
            HistoryType::query()->firstOrCreate(['key' => $type['key']], ['names' => $type['names'], 'position' => $position + 1]);
        }
    }
}
