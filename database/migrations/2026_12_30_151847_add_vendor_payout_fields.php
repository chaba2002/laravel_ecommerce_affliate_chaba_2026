<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_items', fn (Blueprint $t) => $t->decimal('platform_rate', 5, 2)->nullable());
        DB::table('order_items')->update(['platform_rate' => 10]);
        DB::statement('ALTER TABLE withdrawals MODIFY affiliate_id BIGINT UNSIGNED NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
