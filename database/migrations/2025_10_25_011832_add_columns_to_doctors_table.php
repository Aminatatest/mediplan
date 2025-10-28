<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('doctors', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        $table->foreignId('specialty_id')->constrained('specialties')->cascadeOnDelete();
        $table->text('bio')->nullable();
    });
}

public function down(): void
{
    Schema::table('doctors', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropForeign(['specialty_id']);
        $table->dropColumn(['user_id', 'specialty_id', 'bio']);
    });
}
};
