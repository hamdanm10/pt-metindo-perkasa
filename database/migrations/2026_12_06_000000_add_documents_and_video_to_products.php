<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Each product document (brochure, MSDS, TDS, COA) is either an uploaded file (`*_path`) or a link (`*_url`),
 * and so is the product video. `brochure_url`, `tds_path`, and `video_url` already exist.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('brochure_path')->nullable()->after('brochure_url');
            $table->string('msds_path')->nullable()->after('brochure_path');
            $table->string('msds_url', 2048)->nullable()->after('msds_path');
            $table->string('tds_url', 2048)->nullable()->after('tds_path');
            $table->string('coa_path')->nullable()->after('tds_url');
            $table->string('coa_url', 2048)->nullable()->after('coa_path');
            $table->string('video_path')->nullable()->after('video_url');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['brochure_path', 'msds_path', 'msds_url', 'tds_url', 'coa_path', 'coa_url', 'video_path']);
        });
    }
};
