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
        Schema::create('bill_details', function (Blueprint $table) {
            $table->id();
            $table->integer('bill_id')->nullable()->index();
            $table->string('artical_no')->nullable()->index();
            $table->string('no_of_thaan')->comment('no of thaan in article')->default(0)->index();
            $table->string('thaan_per_qty')->comment('no of qty in thaan')->default(0)->index();
            $table->string('total_qty')->default(0)->index();
            $table->string('buying_price')->default(0)->index();
            $table->string('sub_total_amount')->default(0)->index();
            $table->string('discount')->default(0)->index();
            $table->string('amount_after_discount')->default(0)->index();
            $table->string('sgst')->nullable()->index();
            $table->string('cgst')->nullable()->index();
            $table->string('total_amount')->default(0)->index();
            $table->bigInteger('hsn_code')->nullable()->index();
            $table->integer('added_by')->nullable()->index();
            $table->integer('updated_by')->nullable()->index();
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
        Schema::dropIfExists('bill_details');
    }
};
