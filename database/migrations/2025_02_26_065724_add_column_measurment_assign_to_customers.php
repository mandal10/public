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
        Schema::table('customers', function (Blueprint $table) {
            $table->bigInteger('measurment_assign_to')->comment('measurment assign to master ji')->nullable()->index()->after('status');
            $table->bigInteger('measurment_assign_by')->comment('measurment assign to master ji by')->nullable()->index()->after('measurment_assign_to');
            $table->boolean('measurment_status')->default(0)->comment('1 for done and 0 pending')->index()->after('measurment_assign_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('measurment_assign_to');
            $table->dropColumn('measurment_assign_by');
            $table->dropColumn('measurment_status');
        });
    }
};
