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
            $table->integer('pattern_cutter_assign_to')->comment('pattern cutter id')->nullable()->index()->after('assign_by');
            $table->integer('trim_assign_to')->comment('pattern cutter id')->nullable()->index()->after('pattern_cutter_assign_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('pattern_cutter_assign_to');
            $table->dropColumn('trim_assign_to');
        });
    }
};
