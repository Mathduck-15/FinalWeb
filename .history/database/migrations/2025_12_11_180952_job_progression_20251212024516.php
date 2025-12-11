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

        Schema::create('job_progression', function (Blueprint $table) {
    $table->id();                     // primary key
    $table->unsignedBigInteger('user_id');    // FK to users
    $table->unsignedBigInteger('address_id'); // FK to address
    $table->string('task');
    $table->string('progression');
    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('que_id')->references('id')->on('que')->onDelete('cascade');
});

        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_progression');
        //
    }
};
