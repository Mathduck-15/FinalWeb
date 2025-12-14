<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // customer user id (nullable for guest)
            $table->unsignedBigInteger('service_type_id');
            $table->unsignedBigInteger('assigned_technician_id')->nullable();
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('address_line');
            $table->string('city');
            $table->string('country');
            $table->dateTime('preferred_datetime');
            $table->text('notes')->nullable();
            $table->string('status')->default('Pending');
            $table->string('tracking_code')->unique();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('service_type_id')->references('id')->on('service_types');
            $table->foreign('assigned_technician_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
