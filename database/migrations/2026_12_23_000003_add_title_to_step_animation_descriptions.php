<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The title of a station, shown in the dashboard (the list, the dropdown of the process form, and the form of the station), so
     * only the two dashboard languages carry one. It starts as the name the station had in `lang/<locale>/processes.php`. A row can
     * now hold a title without a description, so the description may be empty.
     */
    public function up(): void
    {
        Schema::table('step_animation_descriptions', function (Blueprint $table): void {
            $table->string('title', 100)->nullable()->after('locale');
            $table->string('description', 200)->nullable()->change();
        });

        DB::table('step_animation_descriptions')->whereIn('locale', ['en', 'id'])->orderBy('id')->each(function (object $row): void {
            $key = "processes.animations.{$row->animation}";
            $title = trans($key, [], $row->locale);

            if (is_string($title) && $title !== $key) {
                DB::table('step_animation_descriptions')->where('id', $row->id)->update(['title' => $title]);
            }
        });
    }

    public function down(): void
    {
        DB::table('step_animation_descriptions')->whereNull('description')->delete();

        Schema::table('step_animation_descriptions', function (Blueprint $table): void {
            $table->dropColumn('title');
            $table->string('description', 200)->nullable(false)->change();
        });
    }
};
