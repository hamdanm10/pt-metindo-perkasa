<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The group's offices on the Contact and About maps and in the footer. `descriptions` is the short line under the name,
     * per landing language (locale => text).
     */
    public function up(): void
    {
        Schema::create('landing_offices', function (Blueprint $table): void {
            $table->id();
            $table->string('city', 100);
            $table->string('name', 150);
            $table->json('descriptions')->nullable();
            $table->decimal('latitude', 8, 5);
            $table->decimal('longitude', 8, 5);
            $table->string('timezone', 40);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_offices');
    }
};
