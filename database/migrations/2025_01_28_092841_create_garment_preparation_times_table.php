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
        Schema::create('garment_preparation_times', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('garment_id')->nullable()->index();
            $table->bigInteger('total_garment')->comment('Garment Preparation per day')->nullable()->index();
            $table->date('till_booked_date')->comment('Blocked Booking till date')->nullable()->index();
            $table->boolean('status')->default(0)->comment('1 for active and 0 for deactive')->index();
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
        Schema::dropIfExists('garment_preparation_times');
    }
};
