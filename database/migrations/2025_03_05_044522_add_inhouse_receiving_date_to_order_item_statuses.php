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
        Schema::table('order_item_statuses', function (Blueprint $table) {
            $table->date('inhouse_receiving_date')->nullable()->index()->after('item_current_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_item_statuses', function (Blueprint $table) {
            $table->dropColumn('inhouse_receiving_date');
        });
    }
};
