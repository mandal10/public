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
            $table->string('vendor_id')->nullable()->index();
            $table->string('artical_name')->nullable()->index();
            $table->string('artical_no')->nullable()->index();
            $table->bigInteger('qr_code')->nullable()->index();
            $table->bigInteger('qty')->nullable()->index();
            $table->bigInteger('alert_level')->nullable()->index();
            $table->bigInteger('buying_price')->nullable()->index();
            $table->bigInteger('selling_price')->nullable()->index();
            $table->bigInteger('margin_by_time')->nullable()->index();
            $table->bigInteger('margin_by_amount')->nullable()->index();
            $table->bigInteger('block_no')->nullable()->index();
            $table->longText('images')->nullable()->index();
            $table->bigInteger('added_by')->nullable()->index();
            $table->bigInteger('updated_by')->nullable()->index();
            $table->bigInteger('deleted_by')->nullable()->index();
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
