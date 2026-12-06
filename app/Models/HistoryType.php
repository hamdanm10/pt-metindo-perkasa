<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\HistoryTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * What a history record is about (visit, product shortcoming, ...). Master data filled by `HistoryTypeSeeder`;
 * `names` holds the label per dashboard language (`en`, `id`), and English is the fallback.
 *
 * @property array<string, string> $names
 */
class HistoryType extends Model
{
    /** @use HasFactory<HistoryTypeFactory> */
    use HasFactory;

    protected $fillable = ['key', 'names', 'position'];

    /** @var array<string, string> */
    protected $casts = ['names' => 'array'];

    /**
     * @return HasMany<History, $this>
     */
    public function histories(): HasMany
    {
        return $this->hasMany(History::class);
    }

    /**
     * The name in the language of the page, or English, or the key when no name is set.
     */
    public function label(): string
    {
        return $this->names[app()->getLocale()] ?? $this->names[config()->string('locales.default')] ?? $this->key;
    }
}
