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
        Schema::table('inventory_stocks', function (Blueprint $table) {
            // Change data type of the column
            $table->decimal('buying_price', 15, 2)->default(0)->change();
            $table->decimal('selling_price', 15, 2)->default(0)->change();
            $table->decimal('margin_by_time', 15, 2)->default(0)->change();
            $table->decimal('margin_by_amount', 15, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_stocks', function (Blueprint $table) {
            $table->bigInteger('buying_price')->default(0)->change();
            $table->bigInteger('selling_price')->default(0)->change();
            $table->bigInteger('margin_by_time')->default(0)->change();
            $table->bigInteger('margin_by_amount')->default(0)->change();
        });
    }
};
