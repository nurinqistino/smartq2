<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('queue_id');
            $table->unsignedBigInteger('staff_id');
            $table->datetime('service_start_time');
            $table->datetime('service_end_time')->nullable();
            $table->integer('waiting_time_minutes')->nullable();
            $table->integer('service_time_minutes')->nullable();
            $table->enum('service_outcome', ['Successful', 'Failed', 'Referral', 'Incomplete'])->default('Successful');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('queue_id')->references('queue_id')->on('queues')->onDelete('cascade');
            $table->foreign('staff_id')->references('staff_id')->on('staff')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_logs');
    }
};
