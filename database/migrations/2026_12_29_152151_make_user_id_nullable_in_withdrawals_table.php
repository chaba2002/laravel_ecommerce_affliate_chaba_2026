<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE withdrawals MODIFY user_id BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        // Haturudishi NOT NULL: maombi ya affiliate yana user_id tupu
    }
};