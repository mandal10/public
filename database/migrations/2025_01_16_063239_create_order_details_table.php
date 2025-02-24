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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('order_id')->nullable()->index();
            $table->integer('vendor_id')->nullable()->index();
            $table->bigInteger('inventory_id')->nullable();
            $table->string('item_name')->nullable()->index();
            $table->string('artical_no')->nullable()->index();
            $table->string('mfid')->nullable()->index();
            $table->string('garment_type')->comment('Shirt, Pant, Coat, Suit')->index();
            $table->integer('qty')->default(0)->index();
            $table->bigInteger('stitching_amount')->default(0)->index();
            $table->bigInteger('fabric_amount')->default(0)->comment('fabric selling price')->index();
            $table->integer('buttons')->default(0)->index();
            $table->boolean('quality')->default(0)->comment('1 for Good quality and 0 for kacha try')->index();
            $table->bigInteger('embroidery_amount')->default(0)->index();
            $table->bigInteger('extra_amount')->default(0)->index();
            $table->bigInteger('total_amount')->default(0)->index();
            $table->date('booking_date')->nullable()->index();
            $table->date('delivery_date')->nullable()->index();
            $table->string('item_qr')->nullable()->index();
            $table->string('item_receive_status')->default(0)->comment("1 order item article receive and qr generated else 0")->index();
            $table->bigInteger('tailor_amount')->comment('any extra amount to tailor/master ji')->nullable()->index();
            $table->bigInteger('assign_to')->comment('assign to tailor')->nullable()->index();
            $table->bigInteger('assign_by')->comment('assign to tailor by')->nullable()->index();
            $table->integer('pattern_cutter_assign_to')->comment('pattern cutter id')->nullable()->index();
            $table->integer('trim_assign_to')->comment('pattern cutter id')->nullable()->index();
            $table->integer('status')->default(1)->comment('1 for salesman,2 for measurment, 3 for fabric_collector, 4 for pattern_collector, 5 for trims, 6 for factory Head,7 for tailor,8 for quality check, 9 for inhouse, 10 for trail ,11 for delivery , 12 for billing, 0 for delivered')->index();
            $table->string('discount_voucher')->nullable()->index();
            $table->bigInteger('discount_amount')->default(0)->index();
            $table->json('garment_photo')->nullable();
            $table->json('garment_video')->nullable();
            $table->json('garment_audio')->nullable();
            $table->bigInteger('added_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }
            

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
