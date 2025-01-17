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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('order_id')->nullable()->index();
            $table->integer('item_id')->nullable()->index();
            $table->integer('user_id')->nullable()->index();
            $table->bigInteger('amount')->nullable()->index();
            $table->longText('description')->nullable();
            $table->boolean('status')->default(1)->comment('1 for paid and 0 for pending')->index();
            $table->integer('transaction_type')->comment("1 for credit , 2 for Debit")->nullable()->index();
            $table->integer('transaction_for')->comment("1 for incentive, 2 for bonus, 3 for extra amount")->nullable()->index();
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
        Schema::dropIfExists('transactions');
    }
};
