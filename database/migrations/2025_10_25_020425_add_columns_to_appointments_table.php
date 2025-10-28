<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('appointments', function (Illuminate\Database\Schema\Blueprint $table) {
        if (!Schema::hasColumn('appointments', 'patient_id')) {
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
        }
        if (!Schema::hasColumn('appointments', 'doctor_id')) {
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
        }
        if (!Schema::hasColumn('appointments', 'starts_at')) {
            $table->timestamp('starts_at');
        }
        if (!Schema::hasColumn('appointments', 'ends_at')) {
            $table->timestamp('ends_at');
        }
        if (!Schema::hasColumn('appointments', 'status')) {
            $table->string('status')->default('pending');
        }
    });

    // Index utiles (PostgreSQL, sans Doctrine)
    \Illuminate\Support\Facades\DB::statement('CREATE INDEX IF NOT EXISTS appointments_doctor_starts_at_idx ON public.appointments (doctor_id, starts_at)');
    \Illuminate\Support\Facades\DB::statement('CREATE INDEX IF NOT EXISTS appointments_patient_starts_at_idx ON public.appointments (patient_id, starts_at)');
    \Illuminate\Support\Facades\DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS appointments_doctor_slot_unique ON public.appointments (doctor_id, starts_at)');
}

public function down(): void
{
    \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS appointments_doctor_slot_unique');
    \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS appointments_doctor_starts_at_idx');
    \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS appointments_patient_starts_at_idx');

    Schema::table('appointments', function (Illuminate\Database\Schema\Blueprint $table) {
        if (Schema::hasColumn('appointments', 'patient_id')) $table->dropForeign(['patient_id']);
        if (Schema::hasColumn('appointments', 'doctor_id')) $table->dropForeign(['doctor_id']);
        foreach (['patient_id','doctor_id','starts_at','ends_at','status'] as $c) {
            if (Schema::hasColumn('appointments', $c)) $table->dropColumn($c);
        }
    });
}
};
