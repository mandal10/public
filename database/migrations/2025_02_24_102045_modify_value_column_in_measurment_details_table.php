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
        Schema::table('measurment_details', function (Blueprint $table) {
            $table->string('value')->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('measurment_details', function (Blueprint $table) {
            $table->integer('value')->comment('35, 00,40, etc')->change();
        });
    }
};
