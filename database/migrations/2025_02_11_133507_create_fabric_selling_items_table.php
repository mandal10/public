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
        Schema::create('fabric_selling_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('fabric_selling_id')->nullable()->index();
            $table->integer('inventory_id')->nullable()->index();
            $table->string('mfid')->nullable()->index();
            $table->string('article_no')->nullable()->index();
            $table->string('qty')->default(0)->index();
            $table->string('fabric_amt')->default(0)->index();
            $table->string('receive_by_inventory')->default(0)->comment('1 for receive by inventory, 0 for not receive')->index();
            $table->string('receive_by_delivery')->default(0)->comment('1 for receive by delivery, 0 for not receive')->index();
            $table->string('item_qr')->nullable()->index();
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
        Schema::dropIfExists('fabric_selling_items');
    }
};
