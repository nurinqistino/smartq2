<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id('queue_id');
            $table->unsignedBigInteger('visitor_id');
            $table->unsignedBigInteger('service_type_id');
            $table->unsignedBigInteger('staff_id')->nullable();
            $table->string('queue_number', 20);
            $table->enum('queue_status', ['Waiting', 'Called', 'Serving', 'Completed', 'No Show', 'Cancelled'])->default('Waiting');
            $table->string('counter_number', 10)->nullable();
            $table->datetime('enrollment_time');
            $table->datetime('called_time')->nullable();
            $table->datetime('completed_time')->nullable();
            $table->enum('priority_level', ['Normal', 'Priority', 'VIP'])->default('Normal');
            $table->enum('notification_sent', ['None', 'Sent', 'Failed'])->default('None');
            $table->timestamps();

            $table->foreign('visitor_id')->references('visitor_id')->on('visitors')->onDelete('cascade');
            $table->foreign('service_type_id')->references('service_type_id')->on('service_types')->onDelete('cascade');
            $table->foreign('staff_id')->references('staff_id')->on('staff')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
