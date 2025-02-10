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
        Schema::create('measurments', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id')->nullable()->index();
            $table->integer('user_id')->nullable()->index();
            $table->integer('order_id')->nullable()->index();
            $table->integer('measurment_type')->comment('1 for Length ,2 for Upper body, 3 for lower body, 4 for body type, 5 for shoulder')->nullable()->index();
            $table->integer('value')->comment('only for : 4 for body type, 5 for shoulder')->nullable()->index();
            $table->json('photos')->nullable();
            $table->json('audio')->nullable();
            $table->string('file', 255)->nullable();
            $table->integer('added_by')->nullable()->index();
            $table->integer('updated_by')->nullable()->index();
            $table->integer('deleted_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('measurments');
    }
};
