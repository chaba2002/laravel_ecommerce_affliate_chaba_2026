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
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('from_region'); // Mkoa unaotoka mzigo (mf. Morogoro)
            $table->string('to_region');   // Mkoa unaokwenda mzigo (mf. Dar es Salaam)
            $table->decimal('cost', 10, 2); // Gharama (mf. 10000.00)
            $table->timestamps();

            $table->unique(['from_region', 'to_region']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
