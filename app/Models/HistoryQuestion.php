<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoryQuestion extends Model
{
    protected $fillable = ['history_id', 'question', 'answer'];

    /**
     * @return BelongsTo<History, $this>
     */
    public function history(): BelongsTo
    {
        return $this->belongsTo(History::class);
    }
}
