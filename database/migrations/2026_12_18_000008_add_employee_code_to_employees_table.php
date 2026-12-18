<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::table('employees',function(Blueprint $t){$t->string('employee_code',30)->nullable()->unique()->after('id');});
  DB::table('employees')->whereNull('employee_code')->orderBy('id')->get(['id'])->each(
   fn($e)=>DB::table('employees')->where('id',$e->id)->update(['employee_code'=>'EMP-'.str_pad((string)$e->id,5,'0',STR_PAD_LEFT)])
  );
 }
 public function down(): void {Schema::table('employees',function(Blueprint $t){$t->dropUnique(['employee_code']);$t->dropColumn('employee_code');});}
};
