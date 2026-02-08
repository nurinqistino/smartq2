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
        Schema::table('staff', function (Blueprint $table) {
            // Add email column with unique constraint
            $table->string('email')->unique()->after('staff_name');
            
            // Add staff ID number for KWSP identification
            $table->string('staff_id_number', 50)->unique()->after('email');
            
            // Add created_at and updated_at timestamps if not exists
            if (!Schema::hasColumn('staff', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn(['email', 'staff_id_number']);
        });
    }
};
