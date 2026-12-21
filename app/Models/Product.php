<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A chemical or product used in the steps of a process. `name` is one language; the explanation is per language
 * in the translations. The documents (brochure, MSDS, TDS, COA), the video, and the price are shared by all
 * languages, and so is the photo (`image_path`, an uploaded file). Each document and the video is either an uploaded file (`{kind}_path`) or a link (`{kind}_url`),
 * never both. A request flag (`{kind}_request`, `price_request`) shows "Request to admin" in place of the document or the price without removing what is stored. The shop links (one per marketplace) are in `links`, and each one can be turned off (`is_active`) to hide it from the landing dialog without deleting it.
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /** The downloadable documents, in the order the landing shows them. */
    public const DOCUMENTS = ['brochure', 'msds', 'tds', 'coa'];

    /** Everything stored as a file or a link: the documents and the video. */
    public const MEDIA = [...self::DOCUMENTS, 'video'];

    protected $fillable = [
        'name', 'slug', 'image_path', 'price', 'price_request', 'is_active',
        'brochure_path', 'brochure_url', 'brochure_request', 'msds_path', 'msds_url', 'msds_request',
        'tds_path', 'tds_url', 'tds_request', 'coa_path', 'coa_url', 'coa_request',
        'video_path', 'video_url',
    ];

    /** @var array<string, bool> matches the column defaults, so a product that was just created reads the same as a loaded one */
    protected $attributes = [
        'price_request' => false,
        'brochure_request' => false,
        'msds_request' => false,
        'tds_request' => false,
        'coa_request' => false,
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price' => 'integer',
            'price_request' => 'boolean',
            'brochure_request' => 'boolean',
            'msds_request' => 'boolean',
            'tds_request' => 'boolean',
            'coa_request' => 'boolean',
        ];
    }

    /**
     * @return HasMany<ProductTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(ProductTranslation::class);
    }

    /**
     * @return HasMany<ProductLink, $this>
     */
    public function links(): HasMany
    {
        return $this->hasMany(ProductLink::class)->orderBy('position');
    }

    /**
     * The process steps this product is used in.
     *
     * @return BelongsToMany<ProcessStep, $this>
     */
    public function steps(): BelongsToMany
    {
        return $this->belongsToMany(ProcessStep::class, 'process_step_product');
    }
}
