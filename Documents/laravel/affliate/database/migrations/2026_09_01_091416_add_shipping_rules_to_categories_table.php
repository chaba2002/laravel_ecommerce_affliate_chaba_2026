<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->integer('min_qty_for_extra_cost')->default(1)->after('extra_shipping_cost');
            $table->integer('discount_qty_threshold')->nullable()->after('min_qty_for_extra_cost');
            $table->decimal('discount_percentage', 5, 2)->default(0)->after('discount_qty_threshold');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['min_qty_for_extra_cost', 'discount_qty_threshold', 'discount_percentage']);
        });
    }
};
