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
        Schema::create('good_returns', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('inventory_id')->nullable()->index();
            $table->integer('vendor_id')->nullable()->index();
            $table->integer('hsn_code')->nullable()->index();
            $table->string('article_no')->nullable()->index();
            $table->bigInteger('qty')->default(0)->index();
            $table->bigInteger('rate')->default(0)->index();
            $table->bigInteger('total_amount')->default(0)->index();
            $table->bigInteger('discount')->default(0)->index();
            $table->bigInteger('gst')->default(0)->index();
            $table->bigInteger('sub_total_after_gst')->default(0)->index();
            $table->bigInteger('freight_id')->nullable()->index();
            $table->string('freight_amt')->nullable()->index();
            $table->string('total_freight_amt')->nullable()->index();
            $table->bigInteger('other_charges')->default(0)->index();
            $table->bigInteger('packing')->default(0)->index();
            $table->bigInteger('sub_total_before_gst')->default(0)->index();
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
        Schema::dropIfExists('good_returns');
    }
};
