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
        Schema::table('order_details', function (Blueprint $table) {
            $table->string('qc_audio')->nullable()->after('fabric_image');
            $table->json('qc_images')->nullable()->after('qc_audio');
            $table->string('trial_audio')->nullable()->after('qc_images');
            $table->json('trial_images')->nullable()->after('trial_audio');
            $table->string('altration_assign_to')->nullable()->after('trim_assign_to');
            $table->string('altration_assign_by')->nullable()->after('altration_assign_to');
           // $table->string('altration_amount')->nullable()->after('altration_assign_by');
            $table->date('assign_to_tailor_date')->comment('item assign to tailor date')->nullable()->after('altration_assign_by');
            $table->date('receiving_date_from_tailor')->comment('item to be received from tailor date')->nullable()->after('assign_to_tailor_date');
            $table->string('receive_status_from_tailor')->default(0)->comment('0 not received 1 for received')->after('receiving_date_from_tailor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('qc_audio');
            $table->dropColumn('qc_images');
            $table->dropColumn('trial_audio');
            $table->dropColumn('trial_images');
            $table->dropColumn('assign_to_tailor_date');
            $table->dropColumn('altration_assign_to');
            $table->dropColumn('altration_assign_by');
            //$table->dropColumn('altration_amount');
            $table->dropColumn('receiving_date_from_tailor');
            $table->dropColumn('receive_status_from_tailor');
        });
    }
};
