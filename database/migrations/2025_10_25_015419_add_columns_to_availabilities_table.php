<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('availabilities', function (Illuminate\Database\Schema\Blueprint $table) {
        if (!Schema::hasColumn('availabilities', 'doctor_id')) {
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
        }
        if (!Schema::hasColumn('availabilities', 'date')) {
            $table->date('date');
        }
        if (!Schema::hasColumn('availabilities', 'start_time')) {
            $table->time('start_time');
        }
        if (!Schema::hasColumn('availabilities', 'end_time')) {
            $table->time('end_time');
        }
        if (!Schema::hasColumn('availabilities', 'slot_duration_minutes')) {
            $table->integer('slot_duration_minutes')->default(30);
        }
    });

    // Créer l'index unique SANS Doctrine
    \Illuminate\Support\Facades\DB::statement('
        CREATE UNIQUE INDEX IF NOT EXISTS availabilities_unique_window
        ON public.availabilities (doctor_id, date, start_time, end_time)
    ');
}

public function down(): void
{
    // Supprimer l’index si présent (PostgreSQL)
    \Illuminate\Support\Facades\DB::statement('
        DROP INDEX IF EXISTS availabilities_unique_window
    ');

    Schema::table('availabilities', function (Illuminate\Database\Schema\Blueprint $table) {
        if (Schema::hasColumn('availabilities', 'doctor_id')) {
            $table->dropForeign(['doctor_id']);
        }
        foreach (['doctor_id','date','start_time','end_time','slot_duration_minutes'] as $c) {
            if (Schema::hasColumn('availabilities', $c)) {
                $table->dropColumn($c);
            }
        }
    });
}
};
