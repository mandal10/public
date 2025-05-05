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
        Schema::create('order_item_statuses', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id')->nullable()->index();
            $table->integer('item_id')->nullable()->index();
            $table->integer('customer_id')->nullable()->index();
            $table->integer('salesman_id')->nullable()->index();
            $table->string('item_qr')->nullable()->index();
            $table->integer('measurement_status')->default(0)->comment("1 = order punch, 2 = measurement completed")->index();
            $table->integer('inventory_status')->default(0)->comment("1 = Order received from salesman, 2= order accept and confirm, 3 = Generate QR and send a request for fabric collector, 4 = order send to fabric collector")->index();
            $table->integer('fabric_collector_status')->default(0)->comment("1= order request from inventory, 2 = order received, 3 = Send a request for a pattern cutter, 4 = Order send to a pattern cutter")->index();
            $table->timestamp('fabric_collector_assign_date')->nullable()->index();
            $table->timestamp('fabric_collector_received_date')->nullable()->index();
            $table->integer('pattern_cutter_status')->default(0)->comment("1 = order request form fabric collector, 2 = order received from fabric collector , 3 = order request for trims , 4 = order send to trims")->index();
            $table->timestamp('pattern_cutter_assign_date')->nullable()->index();
            $table->timestamp('pattern_cutter_received_date')->nullable()->index();
            $table->integer('trims_status')->default(0)->comment("1 = order request from pattern cutter , 2 = order received from pattern cutter , 3= order request to factory head , 4 = order send to factory head")->index();
            $table->timestamp('trims_assign_date')->nullable()->index();
            $table->timestamp('trims_received_date')->nullable()->index();
            $table->integer('factory_head_status')->default(0)->comment("1 = Order request from Salesman, 2= Order requests from trims, 3 = Order received from trims, 4 = order assigned to tailor, 5 = order received from tailor, 6 = Order send request to qc, 7 = order sent to qc")->index();
            $table->timestamp('factory_head_assign_date')->nullable()->index();
            $table->timestamp('factory_head_received_date')->nullable()->index();
            $table->integer('quality_status')->default(0)->comment("1 = Order request from factory head, 2 = Order received from factory head, 3 =order request for inhouse, 4 = order sent to inhouse, 5 = Order reassign request to factory head")->index();
            $table->timestamp('quality_assign_date')->nullable()->index();
            $table->timestamp('quality_received_date')->nullable()->index();
            $table->integer('inhouse_status')->default(0)->comment("1 = order request from qc, 2 = order receive from qc, 3 = Order store and assign to block no, 4 = order request from trail, 5 = order conform of trail request, 6 = order sent to trail, 7 = order request from delivery, 8 = order conform of delivery, 9 = order sent to delivery ,")->index();
            $table->timestamp('inhouse_assign_date')->nullable()->index();
            $table->timestamp('inhouse_receiving_date')->nullable()->index();
            $table->integer('trail_status')->default(0)->comment("1 = order request to inhouse, 2 = Order conform from inhouse, 3= order receive from inhouse, 4 = Order sent to alteration, 5 = order receive from alteration, 6 = Order send request to delivery , 7 = order send to delivery ,")->index();
            $table->timestamp('trail_request_date')->nullable()->index();
            $table->timestamp('trail_received_date')->nullable()->index();
            $table->integer('delivery_status')->default(0)->comment("1 = order request to inhouse, 2 = order conform from inhouse, 3 = order received from inhouse & order received from trail , 4 = order request from trail, 5 = Order send request to billing, 6=billing completed,7 = order delivered to customer after billing")->index();
            $table->timestamp('delivery_request_date')->nullable()->index();
            $table->timestamp('delivery_assign_date')->nullable()->index();
            $table->timestamp('delivery_received_date')->nullable()->index();
            $table->integer('billing_status')->default(0)->comment("1 = order request from delivery , 2 = billing completed")->index();
            $table->timestamp('billing_assign_date')->nullable()->index();
            $table->timestamp('billing_complete_date')->nullable()->index();
            $table->integer('item_current_status')->default(15)->comment("1 = advance bill completed, 2 = inventory, 3 = fabric collector, 4 = pattern cutter, 5 = trims, 6 = factory head, 7 = QC, 8 = inhouse, 9 = trail, 10 = alteration 11 = delivery, 12 = billing pending , 13= billing completed ,0 = deliverd to customer,15 order initiated salesman created the order")->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_statuses');
    }
};
