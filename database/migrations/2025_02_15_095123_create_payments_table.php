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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('order_id')->nullable()->index();
            $table->string('fabric_selling_order_id')->nullable()->index();
            $table->string('customer_id')->nullable()->index();
            $table->string('credit_coupon_id')->nullable()->index();
            $table->string('bill_no')->nullable()->index();
            $table->string('gst_amount')->nullable()->index();
            $table->string('paid_amount')->comment('For payment_type 4 amount will be zero')->nullable()->index();
            $table->integer('payment_status')->comment('1 for paid, 2 for pending, 3 for failed')->nullable()->index();
            $table->json('payment_type')->comment('1 for cash, 2 for card, 3 for upi, 4 for credit coupon, 5 cash with credit coupon,6 card with credit coupon,7 upi with credit coupon')->nullable();
            $table->json('amount_with_payment_type')->nullable();
            $table->json('item_id')->nullable();
            $table->string('payment_category_status')->comment('1 for advance payment ,2 for delivery payment , 3 for credit bill pay')->nullable()->index();
            $table->string('bill_pdf')->nullable()->index();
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
        Schema::dropIfExists('payments');
    }
};
