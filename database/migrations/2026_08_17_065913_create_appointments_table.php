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

            // Patient
            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->onDelete('cascade');

            // Doctor
            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->onDelete('cascade');

            // Appointment Date & Time
            $table->date('appointment_date');
            $table->time('appointment_time');

            // Appointment Type
            $table->enum('appointment_type', [
                'Consultation',
                'Follow-up'
            ]);

            // Reason / Symptoms
            $table->text('reason')->nullable();

            // Appointment Status
            $table->enum('status', [
                'Pending',
                'Confirmed',
                'Completed',
                'Cancelled'
            ])->default('Pending');

            // Additional Notes
            $table->text('notes')->nullable();

            $table->timestamps();

            // Same doctor + same date + same time duplicate
            // appointment ko database level par prevent karega
            $table->unique([
                'doctor_id',
                'appointment_date',
                'appointment_time'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};