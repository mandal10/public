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
            $table->bigInteger('qty')->default(0)->index();
            $table->decimal('buying_price', 15, 2)->default(0)->index();
            $table->decimal('sub_total_amount', 15, 2)->default(0)->index();
            $table->bigInteger('discount')->default(0)->index();
            $table->decimal('amount_after_discount', 15, 2)->default(0)->index();
            $table->bigInteger('sgst')->nullable()->index();
            $table->bigInteger('cgst')->nullable()->index();
            $table->decimal('total_amount', 15, 2)->default(0)->index();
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
