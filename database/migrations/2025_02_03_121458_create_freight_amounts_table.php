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
        Schema::create('freight_amounts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('hsn')->nullable()->index();
            $table->string('percent')->nullable()->index();
            $table->boolean('status')->default(1)->comment('1 for active and 0 for deactive')->nullable()->index();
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
        Schema::dropIfExists('freight_amounts');
    }
};
