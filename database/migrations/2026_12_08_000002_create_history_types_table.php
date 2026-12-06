<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_types', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 50)->unique();
            $table->json('names');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index('position');
        });

        // The type moves from a fixed list in the code to this master table (filled by HistoryTypeSeeder).
        // The history records had no real data yet, so the old column is replaced instead of converted.
        Schema::table('histories', function (Blueprint $table): void {
            $table->dropIndex(['type', 'occurred_at']);
            $table->dropColumn('type');
        });

        Schema::table('histories', function (Blueprint $table): void {
            $table->foreignId('history_type_id')->after('customer_id')->constrained('history_types');

            $table->index(['history_type_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::table('histories', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('history_type_id');
            $table->string('type', 30)->default('other')->after('customer_id');

            $table->index(['type', 'occurred_at']);
        });

        Schema::dropIfExists('history_types');
    }
};
