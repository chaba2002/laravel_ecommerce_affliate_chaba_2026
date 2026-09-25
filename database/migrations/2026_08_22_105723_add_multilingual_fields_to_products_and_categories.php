<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('name_en')->nullable()->after('name');
        $table->string('name_sw')->nullable()->after('name_en');
        $table->text('description_en')->nullable()->after('description');
        $table->text('description_sw')->nullable()->after('description_en');
    });

    Schema::table('categories', function (Blueprint $table) {
        $table->string('name_en')->nullable()->after('name');
        $table->string('name_sw')->nullable()->after('name_en');
        $table->text('description_en')->nullable()->after('description');
        $table->text('description_sw')->nullable()->after('description_en');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_sw', 'description_en', 'description_sw']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_sw', 'description_en', 'description_sw']);
        });
    }
};
