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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('fabric_amount')->nullable()->index()->after('advance_payment');
            $table->string('stitching_amount')->nullable()->index()->after('fabric_amount');
            $table->string('discount_coupan')->nullable()->index()->after('stitching_amount');
            $table->string('discount_amount')->nullable()->index()->after('discount_coupan');
            $table->date('delivery_date')->nullable()->index()->after('total_payment');
            
        });
    }
            

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('fabric_amount');
            $table->dropColumn('stitching_amount');
            $table->dropColumn('discount_coupan');
            $table->dropColumn('discount_amount');
            $table->dropColumn('delivery_date');
        });
    }
};
