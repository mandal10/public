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
        Schema::create('incentives', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->bigInteger('type')->comment('1 for Tailor, 2 for Salesman,3 Alterman')->nullable()->index();
            $table->bigInteger('order_type')->comment('1 for Noramal Order, 2 for Fabric selling')->nullable()->index();
            $table->bigInteger('beneficiary_id')->comment('beneficiary_id can be salesman id ,Alterman id from user table and tailor id from tailor table based on type')->nullable()->index();
            $table->bigInteger('order_id')->nullable()->index();
            $table->bigInteger('order_detail_id')->comment('order detail id show order item')->nullable()->index();
            $table->longText('comment')->nullable()->index();
            $table->bigInteger('transaction_type')->comment('1 for credit, 2 for debit')->nullable()->index();
            $table->string('tailor_amount')->comment('In case of type 1 only')->default(0)->index();
            $table->string('tailor_extra_amount')->comment('In case of type 1 only')->default(0)->index();
            $table->string('tailor_article_amount')->comment('In case of type 1 only')->default(0)->index();
            $table->string('amount')->comment('final amount')->default(0)->index();
            $table->boolean('status')->default(0)->comment("1 Paid and 0 for Pending");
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
        Schema::dropIfExists('incentives');
    }
};
