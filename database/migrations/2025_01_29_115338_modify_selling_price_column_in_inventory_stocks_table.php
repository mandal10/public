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
            $table->string('qty')->default(0)->change();
            $table->string('alert_level')->default(0)->change();
            $table->string('buying_price')->default(0)->change();
            $table->string('selling_price')->default(0)->change();
            $table->string('margin_by_time')->default(0)->change();
            $table->string('margin_by_amount')->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_stocks', function (Blueprint $table) {
            $table->bigInteger('qty')->default(0)->change();
            $table->bigInteger('alert_level')->default(0)->change();
            $table->bigInteger('buying_price')->default(0)->change();
            $table->bigInteger('selling_price')->default(0)->change();
            $table->bigInteger('margin_by_time')->default(0)->change();
            $table->bigInteger('margin_by_amount')->default(0)->change();
        });
    }
};
