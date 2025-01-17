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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->bigInteger('user_id')->nullable()->index();
            $table->json('enq_photo')->nullable()->index();
            $table->json('enq_audio')->nullable()->index();
            $table->longText('enq_description')->nullable();
            $table->json('res_photo')->nullable()->index();
            $table->json('res_audio')->nullable()->index();
            $table->longText('res_description')->nullable();
            $table->boolean('status')->default(0)->comment('1 for solved and 0 for pending')->index();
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
        Schema::dropIfExists('enquiries');
    }
};
