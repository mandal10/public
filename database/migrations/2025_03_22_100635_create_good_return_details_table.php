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
        Schema::create('good_return_details', function (Blueprint $table) {
            $table->id();
            $table->integer('good_return_id')->nullable()->index();
            $table->integer('inventory_id')->nullable()->index();
            $table->integer('bill_id')->nullable()->index();
            $table->string('bill_no')->nullable()->index();
            $table->string('hsn_code')->nullable()->index();
            $table->string('article_no')->nullable()->index();
            $table->string('qty')->default(0)->index();
            $table->string('buying_price')->default(0)->index();
            $table->string('sub_total_amount')->default(0)->index();
            $table->string('discount')->default(0)->index();
            $table->string('amount_after_discount')->default(0)->index();
            $table->string('sgst')->nullable()->index();
            $table->string('cgst')->nullable()->index();
            $table->string('tax_amount')->nullable()->index();
            $table->string('total_amount')->default(0)->index();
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
        Schema::dropIfExists('good_return_details');
    }
};
