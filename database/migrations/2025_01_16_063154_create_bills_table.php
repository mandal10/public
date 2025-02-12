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
            $table->string('sub_total', 15, 2)->default(0)->index();
            $table->string('discount')->default(0)->comment('discount in percent')->index();
            $table->string('tax_amount')->default(0)->index();
            $table->string('freight_amt')->default(0)->index();
            $table->string('freight_id')->default(0)->index();
            $table->string('total_freight_amt')->default(0)->index();
            $table->string('other_charges')->default(0)->index();
            $table->string('net_amount')->default(0)->index();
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
