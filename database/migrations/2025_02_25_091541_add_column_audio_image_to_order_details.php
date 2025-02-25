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
            $table->dropColumn('altration_assign_to');
        });
    }
};
