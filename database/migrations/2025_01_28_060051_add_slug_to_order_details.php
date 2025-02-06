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
            $table->string('slug')->nullable()->index()->after('id');
            $table->string('item_receive_status')->default(0)->comment("1 order item article receive and qr generated else 0")->index()->after('item_qr');
            $table->string('mfid')->nullable()->index()->after('artical_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('slug');
            $table->dropColumn('item_receive_status');
           $table->dropColumn('mfid');
        });
    }
};
