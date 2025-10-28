<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('doctors', function (Illuminate\Database\Schema\Blueprint $table) {
        if (!Schema::hasColumn('doctors','is_active')) {
            $table->boolean('is_active')->default(true)->after('consultation_fee');
            $table->index('is_active');
        }
    });
}
public function down(): void
{
    Schema::table('doctors', function (Illuminate\Database\Schema\Blueprint $table) {
        if (Schema::hasColumn('doctors','is_active')) {
            $table->dropIndex(['is_active']);
            $table->dropColumn('is_active');
        }
    });
}
};
