<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id('staff_id');
            $table->string('staff_name', 100);
            $table->string('staff_email', 100)->unique();
            $table->string('phone_number', 20)->nullable();
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('role', ['Counter Staff', 'Supervisor', 'Admin'])->default('Counter Staff');
            $table->string('assigned_counter', 10)->nullable();
            $table->enum('status', ['Logged In', 'On Break', 'Logged Out'])->default('Logged Out');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
