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
        Schema::create('tailors', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('name')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('contact')->nullable()->index();
            $table->string('adhaar')->nullable()->index();
            $table->string('pan')->nullable()->index();
            $table->longText('address')->nullable();
            $table->boolean('status')->default(1)->comment('1 for active and 0 for deactive')->index();
            $table->string('avtar')->comment('tailor image')->nullable()->index();
            $table->string('adhaar_img')->nullable()->index();
            $table->integer('extra_amount')->default(0)->comment('extra bonus amount')->index();
            $table->string('balance')->default(0)->comment('total incentive or extra bonus amount')->index();
            $table->string('machine_no')->comment('tailor machine_no')->nullable()->index();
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
        Schema::dropIfExists('tailors');
    }
};
