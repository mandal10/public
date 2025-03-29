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
        Schema::create('garments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('image')->nullable()->index();
            $table->string('name')->nullable()->index();
            $table->string('body_type')->comment('UB For Upper Body, LB For Lower Body, L For Length')->nullable()->index();
            $table->bigInteger('customer_stiching_price')->default(0);
            $table->bigInteger('tailor_stiching_price')->default(0);
            $table->boolean('status')->default(1)->comment("1 active and 0 for deactive");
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
        Schema::dropIfExists('garments');
    }
};
