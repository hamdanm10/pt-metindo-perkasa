<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The quote beside the clients or the partners slide (`kind` is `client` or `partner`). `quotes` and `roles` are per landing
     * language (locale => text); the name is the same in all of them.
     */
    public function up(): void
    {
        Schema::create('landing_testimonials', function (Blueprint $table): void {
            $table->id();
            $table->string('kind', 10);
            $table->string('name', 100);
            $table->json('quotes');
            $table->json('roles')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['kind', 'is_active', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_testimonials');
    }
};
