<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class EmployeeDocument extends Model {
 use HasFactory;
 protected $fillable=['employee_id','document_type','file_name','file_path','uploaded_at'];
 protected function casts(): array{return ['uploaded_at'=>'datetime'];}
 public function employee(){return $this->belongsTo(Employee::class);}
}
