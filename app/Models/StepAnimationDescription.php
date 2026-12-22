<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The title (dashboard languages only) and what is said about one station of the step animations (`App\Enums\StepAnimation`) in one landing language. The stations
 * themselves are fixed in code; only these texts are edited by the admin.
 */
class StepAnimationDescription extends Model
{
    protected $fillable = ['animation', 'locale', 'title', 'description'];
}
