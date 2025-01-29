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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('vendor_id')->nullable()->index();
            $table->string('bill_no')->nullable()->index();
            $table->date('bill_date')->nullable()->index();
            $table->date('receiving_date')->nullable()->index();
            $table->string('gst')->nullable()->index();
            $table->bigInteger('sgst')->nullable()->index();
            $table->bigInteger('cgst')->nullable()->index();
            $table->decimal('sub_total', 15, 2)->default(0)->index();
            $table->bigInteger('discount')->default(0)->comment('discount in percent')->index();
            $table->bigInteger('tax_amount')->default(0)->index();
            $table->bigInteger('freight_amount')->default(0)->index();
            $table->bigInteger('other_charges')->default(0)->index();
            $table->decimal('net_amount', 15, 2)->default(0)->index();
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
        Schema::dropIfExists('bills');
    }
};
