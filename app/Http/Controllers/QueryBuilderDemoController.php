<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class QueryBuilderDemoController extends Controller {
 public function index(){
  $employees=DB::table('employees')->join('departments','employees.department_id','=','departments.id')->join('designations','employees.designation_id','=','designations.id')->whereNull('employees.deleted_at')->select('employees.employee_code','employees.first_name','employees.last_name','employees.email','departments.name as department_name','designations.name as designation_name','employees.hire_date')->orderBy('employees.last_name')->limit(10)->get();
  $totalEmployees=DB::table('employees')->whereNull('deleted_at')->count();
  $averageSalary=DB::table('employees')->whereNull('deleted_at')->avg('salary');
  $departmentCounts=DB::table('employees')->join('departments','employees.department_id','=','departments.id')->whereNull('employees.deleted_at')->groupBy('departments.name')->select('departments.name',DB::raw('COUNT(employees.id) as employee_count'))->orderBy('departments.name')->get();
  $sampleSearch=DB::table('employees')->whereNull('deleted_at')->where(function($q){$q->where('first_name','like','%a%')->orWhere('email','like','%a%');})->count();
  $activeCount=DB::table('employees')->whereNull('deleted_at')->when(true,fn($q)=>$q->where('is_active',true))->count();
  return view('query-builder-demo',compact('employees','totalEmployees','averageSalary','departmentCounts','sampleSearch','activeCount'));
 }
}
