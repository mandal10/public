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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('comapny_name')->nullable()->index();
            $table->string('account_head_name')->nullable()->index();
            $table->string('gstin')->nullable()->index();
            $table->longText('address')->nullable();
            $table->string('state')->nullable()->index();
            $table->string('city')->nullable()->index();
            $table->bigInteger('gst_state')->nullable()->index();
            $table->string('pan')->nullable()->index();
            $table->date('registration_date')->nullable()->index();
            $table->boolean('status')->default(1)->comment('1 for active and 0 for deactive')->nullable()->index();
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
        Schema::dropIfExists('vendors');
    }
};
