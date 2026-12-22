<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The social media accounts of the company shown on the Contact page. `platform` is one of the platforms the landing has an icon for.
     */
    public function up(): void
    {
        Schema::create('landing_social_links', function (Blueprint $table): void {
            $table->id();
            $table->string('platform', 20);
            $table->string('url', 2048);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_social_links');
    }
};
