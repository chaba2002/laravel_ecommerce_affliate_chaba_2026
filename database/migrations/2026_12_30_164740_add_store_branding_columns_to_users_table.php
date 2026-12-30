<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'store_name')) {
                $table->string('store_name')->nullable();
            }
            if (!Schema::hasColumn('users', 'store_description')) {
                $table->text('store_description')->nullable();
            }
            if (!Schema::hasColumn('users', 'logo')) {
                $table->string('logo')->nullable();
            }
            if (!Schema::hasColumn('users', 'banner')) {
                $table->string('banner')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter(
                ['logo', 'banner', 'store_description', 'store_name'],
                fn (string $col) => Schema::hasColumn('users', $col)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
