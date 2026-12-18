<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('employee_documents',function(Blueprint $t){$t->id();$t->foreignId('employee_id')->constrained()->cascadeOnDelete();$t->string('document_type');$t->string('file_name');$t->string('file_path');$t->timestamp('uploaded_at')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('employee_documents');}};
