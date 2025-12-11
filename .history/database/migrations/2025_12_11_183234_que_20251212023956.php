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

        Schema::create('que', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('task_id'); // rename bigint column if needed
            $table->unsignedBigInteger('address_id');
            $table->string('task'); // keep this if it's the main task name
            $table->string('specific');
            $table->string('assigned');
            $table->timestamps();
        
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('address_id')->references('id')->on('address')->onDelete('cascade');
        });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('que');
    }
};
