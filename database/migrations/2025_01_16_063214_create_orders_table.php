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
            $table->integer('customer_id')->nullable()->index();
            $table->string('order_no')->nullable()->index();
            $table->integer('order_type')->default(1)->comment('1 for stitching and 2 for fabric')->index();
            $table->bigInteger('measurment_assign_to')->comment('measurment assign to master ji')->nullable()->index();
            $table->boolean('measurment_status')->default(0)->comment('1 for done and 0 pending')->index();
            $table->boolean('status')->default(1)->comment('1 for delivered, 0 for pending')->index();
            $table->integer('total_item')->default(0)->index();
            $table->date('delivery_date')->nullable()->index();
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
