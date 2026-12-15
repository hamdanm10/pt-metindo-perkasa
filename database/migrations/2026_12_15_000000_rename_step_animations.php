<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The cartoon animations were replaced by a library with one animation per station of the plating line. A step that
 * had an old animation gets the closest new one; the old inspection animation has no counterpart and is cleared.
 */
return new class extends Migration
{
    private const MAP = [
        'degreasing' => 'soak_clean',
        'rinsing' => 'rinse_city',
        'pickling' => 'acid_pickling',
        'plating' => 'plating_nickel',
        'passivation' => 'passivation_blue',
        'drying' => 'drying',
        'baking' => 'drying',
    ];

    public function up(): void
    {
        foreach (self::MAP as $old => $new) {
            DB::table('process_steps')->where('animation', $old)->update(['animation' => $new]);
        }

        DB::table('process_steps')->where('animation', 'inspection')->update(['animation' => null]);
    }

    public function down(): void
    {
        // The old drawings no longer exist, so there is nothing to restore.
    }
};
