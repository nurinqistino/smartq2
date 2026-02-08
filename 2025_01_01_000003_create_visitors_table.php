<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id('visitor_id');
            $table->string('visitor_fullname', 100);
            $table->string('phone_number', 20);
            $table->string('visitor_email', 100)->nullable();
            $table->datetime('check_in_time');
            $table->string('qr_code', 100)->unique();
            $table->string('tracking_link', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
