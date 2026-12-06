<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whatsapp_agents', function (Blueprint $table): void {
            $table->string('slug', 120)->nullable()->after('name');
        });

        $taken = [];

        foreach (DB::table('whatsapp_agents')->orderBy('id')->get(['id', 'name']) as $row) {
            $base = Str::slug((string) $row->name) ?: 'contact';
            $slug = $base;

            for ($i = 2; in_array($slug, $taken, true); $i++) {
                $slug = $base.'-'.$i;
            }

            $taken[] = $slug;

            DB::table('whatsapp_agents')->where('id', $row->id)->update(['slug' => $slug]);
        }

        Schema::table('whatsapp_agents', function (Blueprint $table): void {
            $table->string('slug', 120)->nullable(false)->change();
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('whatsapp_agents', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
