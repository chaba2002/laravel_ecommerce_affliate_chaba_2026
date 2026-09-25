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
        Schema::table('orders', function (Blueprint $table) {
            // Tunaziongeza zikiwa nullable ili oda za zamani zisipewe error
            $table->string('region')->nullable()->after('order_number');
            $table->string('district')->nullable()->after('region');
            $table->string('ward')->nullable()->after('district');
            $table->string('street')->nullable()->after('ward');
            $table->text('address_notes')->nullable()->after('street'); // Nimetumia text kwa ajili ya maelezo marefu
            $table->string('guest_name')->nullable()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Hapa tunaweka jinsi ya kuzifuta ikitokea tunataka kurudisha nyuma (rollback)
            $table->dropColumn(['region', 'district', 'ward', 'street', 'address_notes', 'guest_name']);
        });
    }
};