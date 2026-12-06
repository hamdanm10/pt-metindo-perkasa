<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\HistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An entry in the history of a customer or a distributor: a visit, a shortcoming of a product, or anything else worth
 * keeping, with a title, a description, the questions asked and their answers, and files (images, documents, videos).
 */
class History extends Model
{
    /** @use HasFactory<HistoryFactory> */
    use HasFactory;

    public const MAX_FILES = 10;

    public const MAX_QUESTIONS = 20;

    protected $fillable = ['customer_id', 'history_type_id', 'title', 'description', 'occurred_at', 'product_id', 'service_id', 'created_by'];

    /** @var array<string, string> */
    protected $casts = ['occurred_at' => 'date'];

    /**
     * @return HasMany<HistoryQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(HistoryQuestion::class)->orderBy('id');
    }

    /**
     * @return HasMany<HistoryFile, $this>
     */
    public function files(): HasMany
    {
        return $this->hasMany(HistoryFile::class)->orderBy('id');
    }

    /**
     * The customer or distributor the record is about.
     *
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * @return BelongsTo<HistoryType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(HistoryType::class, 'history_type_id');
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Service, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
