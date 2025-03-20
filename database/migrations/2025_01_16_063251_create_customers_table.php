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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('customer_id')->nullable()->index();
            $table->string('name')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('contact')->nullable()->index();
            $table->string('city')->nullable()->index();
            $table->string('state')->nullable()->index();
            $table->string('avtar')->nullable()->index();
            $table->json('physique_image')->nullable();
            $table->longText('address')->nullable();
            $table->boolean('status')->default(1)->comment('1 for active and 0 for deactive')->nullable()->index();
            $table->bigInteger('measurment_assign_to')->comment('measurment assign to master ji')->nullable()->index();
            $table->bigInteger('measurment_assign_by')->comment('measurment assign to master ji by')->nullable()->index();
            $table->boolean('measurment_status')->default(0)->comment('1 for done and 0 pending')->index();
            $table->boolean('is_measurment_done_once')->default(0)->comment('1 for yes and 0 no')->index();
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
        Schema::dropIfExists('customers');
    }
};
