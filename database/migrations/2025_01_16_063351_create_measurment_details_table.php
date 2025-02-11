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
        Schema::create('measurment_details', function (Blueprint $table) {
            $table->id();
            $table->integer('measurment_id')->nullable()->index();
            $table->integer('customer_id')->nullable()->index();
            $table->integer('measurement_type')->comment('1 for Length ,2 for Upper body, 3 for lower body, 4 for body type, 5 for shoulder')->nullable()->index();
            $table->bigInteger('order_id')->nullable()->index();
            $table->string('key')->comment('shirt, pant, BL, AC, L, etc')->nullable()->index();
            $table->integer('value')->comment('35, 00,40, etc')->nullable()->index();
            $table->integer('updated_by')->nullable()->index();
            $table->integer('added_by')->nullable()->index();
            $table->integer('deleted_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('measurment_details');
    }
};
