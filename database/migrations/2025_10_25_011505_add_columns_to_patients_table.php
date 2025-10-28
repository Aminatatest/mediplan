<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('patients', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        $table->date('birth_date')->nullable();
        $table->string('phone')->nullable();
    });
}

public function down(): void
{
    Schema::table('patients', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn(['user_id', 'birth_date', 'phone']);
    });
}
};
