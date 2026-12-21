<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The online stores of the E-commerce dialog in the hero. `color` is the store's brand color (#rrggbb), used for its icon only.
     */
    public function up(): void
    {
        Schema::create('landing_marketplaces', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('url', 2048);
            $table->string('color', 7);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_marketplaces');
    }
};
