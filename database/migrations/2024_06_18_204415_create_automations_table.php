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
        Schema::create('automations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id");
            $table->foreign('user_id')->on('users')->references('id');
            $table->unsignedBigInteger("customer_id");
            $table->foreign('customer_id')->on('customers')->references('id');
            $table->text("text");
            $table->string("date");
            $table->string("time");
            $table->string("period");
            $table->string("sid")->nullable();
            $table->tinyInteger("state")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automations');
    }
};
