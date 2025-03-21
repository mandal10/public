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
        Schema::create('credit_coupons', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('coupon_code')->nullable()->index();
            $table->integer('customer_id')->nullable()->index();
            $table->integer('order_id')->nullable()->index();
            $table->integer('fabric_selling_order_id')->nullable()->index();
            $table->float('credit_amount')->nullable();
            $table->boolean('status')->default(1)->comment("1 active and 0 for inactive");
            $table->text('remark')->nullable();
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
        Schema::dropIfExists('credit_coupons');
    }
};
