<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Hizi pia zinakuwa nullable kwa sababu oda inaweza kuwa na bidhaa za kawaida zisizo na siku au uzito maalum
            $table->date('hatch_date')->nullable()->after('price');
            $table->string('chick_age_at_purchase')->nullable()->after('hatch_date');
            $table->string('item_specifications')->nullable()->after('chick_age_at_purchase'); // Kuhifadhi uzito au maelezo ya ziada wakati wa ununuzi
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['hatch_date', 'chick_age_at_purchase', 'item_specifications']);
        });
    }
};