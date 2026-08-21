<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            // Appointment Type
            $table->enum('appointment_type', [
                'Consultation',
                'Follow-up'
            ])->after('appointment_time');

            // Reason / Symptoms
            $table->text('reason')
                  ->nullable()
                  ->after('appointment_type');

            // Status
            $table->enum('status', [
                'Pending',
                'Confirmed',
                'Completed',
                'Cancelled'
            ])
            ->default('Pending')
            ->change();

            // Prevent duplicate appointment
            // Same doctor + same date + same time
            $table->unique([
                'doctor_id',
                'appointment_date',
                'appointment_time'
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            $table->dropUnique([
                'doctor_id',
                'appointment_date',
                'appointment_time'
            ]);

            $table->dropColumn([
                'appointment_type',
                'reason'
            ]);

            $table->string('status')
                  ->default('Pending')
                  ->change();
        });
    }
};