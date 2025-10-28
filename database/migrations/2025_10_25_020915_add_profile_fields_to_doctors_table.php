<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('doctors', function (Illuminate\Database\Schema\Blueprint $table) {
        if (!Schema::hasColumn('doctors', 'first_name')) $table->string('first_name')->nullable()->after('id');
        if (!Schema::hasColumn('doctors', 'last_name')) $table->string('last_name')->nullable()->after('first_name');
        if (!Schema::hasColumn('doctors', 'experience_years')) $table->unsignedSmallInteger('experience_years')->default(0)->after('bio');
        if (!Schema::hasColumn('doctors', 'consultation_fee')) $table->decimal('consultation_fee', 10, 2)->default(0)->after('experience_years');
        if (!Schema::hasColumn('doctors', 'phone')) $table->string('phone')->nullable()->after('consultation_fee');
    });
}

public function down(): void
{
    Schema::table('doctors', function (Illuminate\Database\Schema\Blueprint $table) {
        foreach (['first_name','last_name','experience_years','consultation_fee','phone'] as $c) {
            if (Schema::hasColumn('doctors', $c)) $table->dropColumn($c);
        }
    });
}
};
