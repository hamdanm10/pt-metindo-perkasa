<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The on and off switch of the e-commerce links moves from the product (`products.show_shop_links`, all shops
 * at once) to each link (`product_links.is_active`). A product that had its shops turned off keeps every
 * link, now turned off one by one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_links', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true)->after('url');
        });

        DB::table('product_links')
            ->whereIn('product_id', DB::table('products')->where('show_shop_links', false)->select('id'))
            ->update(['is_active' => false]);

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('show_shop_links');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->boolean('show_shop_links')->default(true)->after('is_active');
        });

        Schema::table('product_links', function (Blueprint $table): void {
            $table->dropColumn('is_active');
        });
    }
};
