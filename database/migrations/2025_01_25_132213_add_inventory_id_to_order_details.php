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
            $table->bigInteger('inventory_id')->nullable()->after('vendor_id');
            $table->bigInteger('added_by')->nullable()->after('garment_audio');
            $table->bigInteger('updated_by')->nullable()->after('added_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('inventory_id');
            $table->dropColumn('added_by');
            $table->dropColumn('updated_by');
        });
    }
};
