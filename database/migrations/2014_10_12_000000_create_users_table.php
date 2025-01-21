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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('role_id')->nullable()->index();
            $table->string('username')->nullable()->index();
            $table->string('name')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('contact')->nullable()->index();
            $table->string('password')->nullable()->index();
            $table->string('avtar')->nullable()->index();
            $table->longText('address')->nullable();
            $table->boolean('status')->default(0)->comment('1 for active and 0 for deactive')->index();
            $table->integer('balance')->default(0)->comment('total incentive or extra bonus amount')->index();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
