<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Msafirishaji aliyekabidhiwa oda hii (User mwenye role 'courier')
            $table->foreignId('courier_id')->nullable()
                  ->after('affiliate_id')
                  ->constrained('users')
                  ->nullOnDelete();
        });

        Schema::create('delivery_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->string('note')->nullable(); // mfano: "Ameondoka ghala", "Njiani", "Amefika"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_id');
        });
        Schema::dropIfExists('delivery_locations');
    }
};