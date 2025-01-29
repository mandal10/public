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
        Schema::table('measurments', function (Blueprint $table) {
            $table->dropColumn('photos');
            $table->dropColumn('audio');
            $table->json('file')->nullable()->after('value');
            $table->bigInteger('order_id')->nullable()->index()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('measurments', function (Blueprint $table) {
            $table->json('photos')->after('value'); 
            $table->json('audio')->after('photos'); 
            $table->dropColumn('file');
            $table->dropColumn('order_id');
        });
    }
};