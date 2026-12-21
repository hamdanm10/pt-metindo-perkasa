<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The logos of the clients and partners slides. `kind` is `client` or `partner`; `logo_path` is a WebP on the public disk.
     */
    public function up(): void
    {
        Schema::create('landing_clients', function (Blueprint $table): void {
            $table->id();
            $table->string('kind', 10);
            $table->string('name', 150);
            $table->string('logo_path');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['kind', 'is_active', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_clients');
    }
};
