<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per text of the landing the admin has set, and per language (`*` for a value that is the same in all of them).
     */
    public function up(): void
    {
        Schema::create('landing_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 100);
            $table->string('locale', 5);
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['key', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_contents');
    }
};
