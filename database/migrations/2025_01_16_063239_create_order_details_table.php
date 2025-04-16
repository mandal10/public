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
            $table->string('item_no')->nullable()->index();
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
            $table->boolean('good_quality')->default(0)->comment('1 for yes and 0 for no')->index();
            $table->boolean('kacha_quality')->default(0)->comment('1 for yes and 0 for no')->index();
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
            $table->string('altration_assign_to')->nullable();
            $table->string('altration_assign_by')->nullable();
            $table->date('alteration_assign_date')->comment('item assign for alteration date')->nullable();
            $table->date('receiving_from_alteration_date')->comment('item to be received from alteration date')->nullable();
            $table->string('receive_status_from_alteration')->default(0)->comment('0 not received 1 for received');
            $table->timestamp('received_from_alteration')->comment('item received from altera man')->nullable();
            $table->json('alteration_images')->nullable();
            $table->json('alteration_audio')->nullable();
            $table->string('altration_amount')->nullable();
            $table->date('assign_to_tailor_date')->comment('item assign to tailor date')->nullable();
            $table->date('receiving_date_from_tailor')->comment('item to be received from tailor date')->nullable();
            $table->string('receive_status_from_tailor')->default(0)->comment('0 not received 1 for received');
            $table->timestamp('received_from_tailor')->comment('item received from tailor')->nullable();
            $table->integer('status')->default(1)->comment('1 for salesman,2 for measurment, 3 for fabric_collector, 4 for pattern_collector, 5 for trims, 6 for factory Head,7 for tailor,8 for quality check, 9 for inhouse, 10 for trail ,11 for delivery , 12 for billing, 0 for delivered')->index();
            $table->string('discount_voucher')->nullable()->index();
            $table->bigInteger('discount_amount')->default(0)->index();
            $table->json('garment_photo')->nullable();
            $table->json('garment_video')->nullable();
            $table->json('garment_audio')->nullable();
            $table->json('fabric_image')->comment("only in case when order_type/order_add_from is 2(i.e order added by measurment app)")->nullable();
            $table->string('qc_audio')->nullable();
            $table->json('qc_images')->nullable();
            $table->string('trial_audio')->nullable();
            $table->json('trial_images')->nullable();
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
