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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('customer_id')->nullable()->index();
            $table->string('order_no')->nullable()->index();
            $table->integer('order_type')->default(1)->comment('1 for stitching with fabric and 2 for stitching without fabric')->index();
            $table->integer('order_add_from')->default(1)->comment('1 for salesman app and 2 for measurment app')->index();
            $table->bigInteger('measurment_assign_to')->comment('measurment assign to master ji')->nullable()->index();
            $table->boolean('measurment_status')->default(0)->comment('1 for done and 0 pending')->index();
            $table->boolean('status')->default(1)->comment('1 for delivered, 0 for pending')->index();
            $table->integer('total_item')->default(0)->index();
            $table->boolean('advance_payment_status')->default(0)->comment("1 advance payment received and 0 for pending");
            $table->bigInteger('advance_payment')->nullable();
            $table->string('fabric_amount')->nullable()->index();
            $table->string('stitching_amount')->nullable()->index();
            $table->string('discount_coupon')->nullable()->index();
            $table->string('discount_amount')->nullable()->index();
            $table->string('credit_coupon')->nullable()->index();
            $table->string('credit_coupon_amount')->nullable()->index();
            $table->bigInteger('total_payment')->nullable();
            $table->date('delivery_date')->nullable()->index();
            $table->string('inhouse_order_block_no')->nullable()->comment('Block no for orders')->index();
            $table->boolean('inhouse_item_storage_status')->default(0)->comment('1 for stored, 0 for pending')->index();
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
        Schema::dropIfExists('orders');
    }
};
