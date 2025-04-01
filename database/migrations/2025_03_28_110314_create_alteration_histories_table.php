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
        Schema::create('alteration_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('alterman_id')->nullable()->index();
            $table->integer('order_id')->nullable()->index();
            $table->integer('item_id')->nullable()->index();
            $table->integer('customer_id')->nullable()->index();
            $table->longText('description')->nullable();
            $table->string('altration_amount')->default(0)->index();
            $table->date('alteration_assign_date')->comment('item assign for alteration date')->nullable();
            $table->date('receiving_from_alteration_date')->comment('item to be received from alteration date')->nullable();
            $table->json('alteration_images')->nullable();
            $table->json('alteration_audio')->nullable();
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
        Schema::dropIfExists('alteration_histories');
    }
};
