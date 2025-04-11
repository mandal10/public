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
            $table->string('gr_number')->nullable()->index();
            $table->integer('vendor_id')->nullable()->index();
            $table->integer('transport_id')->nullable()->index();
            $table->string('e_way_bill')->nullable()->index();
            $table->string('vendor_state')->nullable()->index();
            $table->string('freight_outward')->default(0)->index();
            $table->string('invoice_number')->nullable()->index();
            $table->string('invoice_fy')->nullable()->comment("financial year of invoice")->index();
            $table->string('sub_total_before_gst')->default(0)->index();
            $table->string('tax_amount')->default(0)->index();
            $table->string('sub_total_after_gst')->default(0)->index();
            $table->string('freight_id')->nullable()->index();
            $table->string('freight_amt')->nullable()->index();
            $table->string('total_freight_amt')->nullable()->index();
            $table->string('other_charges')->default(0)->index();
            $table->string('packing')->default(0)->index();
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
        Schema::dropIfExists('good_returns');
    }
};
