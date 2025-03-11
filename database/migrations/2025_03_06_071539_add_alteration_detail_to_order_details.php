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
            $table->date('alteration_assign_date')->comment('item assign for alteration date')->nullable()->after('altration_assign_by');
            $table->date('receiving_from_alteration_date')->comment('item to be received from alteration date')->nullable()->after('alteration_assign_date');
            $table->string('receive_status_from_alteration')->default(0)->comment('0 not received 1 for received')->after('receiving_from_alteration_date');
            $table->boolean('good_quality')->default(0)->comment('1 for yes and 0 for no')->index()->after('quality');
            $table->boolean('kacha_quality')->default(0)->comment('1 for yes and 0 for no')->index()->after('good_quality');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('alteration_assign_date');
            $table->dropColumn('receiving_from_alteration_date');
            $table->dropColumn('receive_status_from_alteration');
            $table->dropColumn('good_quality');
            $table->dropColumn('kacha_quality');
        });
    }
};
