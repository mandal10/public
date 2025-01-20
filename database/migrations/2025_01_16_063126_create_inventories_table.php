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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('vendor_id')->nullable()->index();
            $table->string('artical_name')->nullable()->index();
            $table->string('mfid')->nullable()->index();
            $table->string('artical_no')->nullable()->index();
            $table->bigInteger('qr_code')->nullable()->index();
            $table->bigInteger('qty')->default(0)->index();
            $table->bigInteger('alert_level')->default(0)->index();
            $table->bigInteger('buying_price')->default(0)->index();
            $table->bigInteger('selling_price')->default(0)->index();
            $table->bigInteger('margin_by_time')->default(0)->index();
            $table->bigInteger('margin_by_amount')->default(0)->index();
            $table->bigInteger('block_no')->nullable()->index();
            $table->json('images')->nullable();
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
        Schema::dropIfExists('inventories');
    }
};
