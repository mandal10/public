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
        Schema::create('extra_fabrics', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('inventory_id')->nullable()->index();
            $table->string('article_no')->nullable()->index();
            $table->string('mfid')->nullable()->index();
            $table->bigInteger('qty')->default(0)->index();
            $table->longText('note')->nullable();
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
        Schema::dropIfExists('extra_fabrics');
    }
};
