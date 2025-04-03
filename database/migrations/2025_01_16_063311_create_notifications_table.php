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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type')->comment('1 for inventory, 2 for order')->nullable()->index();
            $table->string('inventory_id')->nullable()->index();
            $table->string('order_id')->nullable()->index();
            $table->string('order_item_id')->nullable()->index();
            $table->string('assign_to')->comment('assign to trim by Factory head')->nullable()->index();
            $table->string('assign_by')->comment('assign by factory head to trim')->nullable()->index();
            $table->longText('description')->nullable();
            $table->boolean('is_read')->default(0)->comment('1 for read, 0 for pending')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
