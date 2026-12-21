<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A flag set shows "Request to admin" in place of the document or the price, while the stored file, link, or
     * price stays as it is.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->boolean('brochure_request')->default(false)->after('brochure_url');
            $table->boolean('msds_request')->default(false)->after('msds_url');
            $table->boolean('tds_request')->default(false)->after('tds_url');
            $table->boolean('coa_request')->default(false)->after('coa_url');
            $table->boolean('price_request')->default(false)->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['brochure_request', 'msds_request', 'tds_request', 'coa_request', 'price_request']);
        });
    }
};
