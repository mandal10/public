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
            $table->boolean('advance_payment_status')->default(0)->comment("1 advance payment received and 0 for pending")->after('total_item');
            $table->bigInteger('advance_payment')->nullable()->after('advance_payment_status');
            $table->bigInteger('total_payment')->nullable()->after('advance_payment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('advance_payment_status');
            $table->dropColumn('total_payment');
            $table->dropColumn('advance_payment');
        });
    }
};
