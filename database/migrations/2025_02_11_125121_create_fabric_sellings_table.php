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
        Schema::create('fabric_sellings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('order_no')->nullable()->index();
            $table->string('customer_id')->nullable()->index();
            $table->string('total_item')->nullable()->index();
            $table->string('sub_total_amount')->default(0)->index();
            $table->string('discount_voucher')->nullable()->index();
            $table->string('discount')->nullable()->index();
            $table->string('credit_coupon')->nullable()->index();
            $table->string('credit_coupon_amount')->nullable()->index();
            $table->string('total_amount')->default(0)->index();
            $table->string('status')->default(0)->comment('1 for send to delivery,2 for received by delivery,3 for delivered , 0 for pending')->index();
            $table->string('payment_status')->default(0)->comment('1 for Paid, 0 for Pending')->index();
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
        Schema::dropIfExists('fabric_sellings');
    }
};
