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
 * never both. The shop links (one per marketplace) are in `links`, and `show_shop_links` turns their E-commerce part of the landing dialog on or off without deleting them.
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
        'name', 'slug', 'image_path', 'price', 'is_active', 'show_shop_links',
        'brochure_path', 'brochure_url', 'msds_path', 'msds_url', 'tds_path', 'tds_url', 'coa_path', 'coa_url',
        'video_path', 'video_url',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'show_shop_links' => 'boolean', 'price' => 'integer'];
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
