<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
class Employee extends Model {
 use HasFactory,SoftDeletes;
 protected $fillable=['employee_code','first_name','last_name','email','phone','department_id','designation_id','date_of_birth','hire_date','salary','is_active'];
 protected function casts():array{return ['date_of_birth'=>'date','hire_date'=>'date','salary'=>'decimal:2','is_active'=>'boolean','deleted_at'=>'datetime'];}
 public function department(){return $this->belongsTo(Department::class);}
 public function designation(){return $this->belongsTo(Designation::class);}
 public function documents(){return $this->hasMany(EmployeeDocument::class);}
 public function projects(){return $this->belongsToMany(Project::class)->withPivot(['assigned_date','project_role','assignment_status'])->withTimestamps();}
 public function profile(){return $this->hasOne(EmployeeProfile::class);}
 public function getFullNameAttribute():string{return trim($this->first_name.' '.$this->last_name);}
 public function scopeSearch(Builder $q,?string $term):Builder{return $q->when($term,function($q)use($term){$q->where(function($s)use($term){$s->where('first_name','like',"%$term%")->orWhere('last_name','like',"%$term%")->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?",["%$term%"])
 ->orWhere('email','like',"%$term%")->orWhere('employee_code','like',"%$term%");});});}
 public function scopeInDepartments(Builder $q,array $ids):Builder{return $q->when($ids,fn($x)=>$x->whereIn('department_id',$ids));}
 public function scopeInDesignations(Builder $q,array $ids):Builder{return $q->when($ids,fn($x)=>$x->whereIn('designation_id',$ids));}
 public function scopeEmploymentStatuses(Builder $q,array $s):Builder{return $q->when($s,fn($x)=>$x->whereIn('is_active',array_map(fn($v)=>$v==='active',$s)));}
 public function scopeHiredBetween(Builder $q,?string $from,?string $to):Builder{return $q->when($from,fn($x)=>$x->whereDate('hire_date','>=',$from))->when($to,fn($x)=>$x->whereDate('hire_date','<=',$to));}
}
