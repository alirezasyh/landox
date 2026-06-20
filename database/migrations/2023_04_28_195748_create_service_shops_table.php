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
        Schema::create('service_shops', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id");
            $table->foreign('user_id')->on('users')->references('id');
            $table->unsignedBigInteger("service_id");
            $table->foreign('service_id')->references('id')->on('services');
            $table->unsignedBigInteger("shop_id");
            $table->foreign('shop_id')->references('id')->on('shoping_histories');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_shops');
    }
};
