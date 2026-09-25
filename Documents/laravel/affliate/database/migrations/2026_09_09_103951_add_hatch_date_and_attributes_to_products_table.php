<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tunazifanya zote ziwe 'nullable' (si lazima kwa kila bidhaa)
            $table->date('hatch_date')->nullable()->after('stock'); 
            $table->string('chick_age_days')->nullable()->after('hatch_date'); // Inaweza kuwa "Siku 1", "Wiki 2", au "Miezi 4"
            $table->string('average_weight')->nullable()->after('chick_age_days'); // Mfano: "1.5 kg" kwa kuku wakubwa/incitabor
            $table->text('product_attributes')->nullable()->after('average_weight'); // Maelezo ya ziada (mfano: Aina ya kuku, chakula walichokula, n.k)
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['hatch_date', 'chick_age_days', 'average_weight', 'product_attributes']);
        });
    }
};