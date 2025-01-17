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
        Schema::create('order_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id')->nullable()->index();
            $table->integer('item_id')->nullable()->index();
            $table->integer('user_id')->nullable()->index();
            $table->integer('customer_id')->nullable()->index();
            $table->longText('description')->nullable();
            $table->integer('assign_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_histories');
    }
};
