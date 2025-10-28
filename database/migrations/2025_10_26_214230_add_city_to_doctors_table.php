<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
  Schema::table('doctors', function(Illuminate\Database\Schema\Blueprint $t){
    if (!Schema::hasColumn('doctors','city')) $t->string('city')->nullable()->after('phone');
  });
}
public function down(): void {
  Schema::table('doctors', function(Illuminate\Database\Schema\Blueprint $t){
    if (Schema::hasColumn('doctors','city')) $t->dropColumn('city');
  });
}
};
