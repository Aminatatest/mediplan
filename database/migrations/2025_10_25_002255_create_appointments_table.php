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
        $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
        $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
        $table->timestamp('starts_at');
        $table->timestamp('ends_at');
        $table->string('status')->default('pending'); // pending|confirmed|cancelled
        $table->timestamps();

        $table->index(['doctor_id', 'starts_at']);
        $table->index(['patient_id', 'starts_at']);
        $table->unique(['doctor_id', 'starts_at'], 'appointments_doctor_slot_unique');
    });
}

public function down(): void
{
    Schema::dropIfExists('appointments');
}
};
