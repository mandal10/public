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
        Schema::table('inventories', function (Blueprint $table) {
            DB::statement('
            ALTER TABLE inventories 
            ADD COLUMN total_price DECIMAL(10, 2) GENERATED ALWAYS AS (qty * selling_price) STORED AFTER images;
        ');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            DB::statement('ALTER TABLE inventories DROP COLUMN total_price');
        });
    }
};
