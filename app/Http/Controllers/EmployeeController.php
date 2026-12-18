<?php
namespace App\Http\Controllers;
use App\Models\Employee; use App\Models\Department; use App\Models\Designation;
use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class EmployeeController extends Controller {
 public function index(Request $r){
  $v=$r->validate([
   'search'=>['nullable','string','max:100'],
   'departments'=>['sometimes','array'],'departments.*'=>['integer','distinct','exists:departments,id'],
   'designations'=>['sometimes','array'],'designations.*'=>['integer','distinct','exists:designations,id'],
   'statuses'=>['sometimes','array'],'statuses.*'=>['string',Rule::in(['active','inactive'])],
   'date_from'=>['nullable','date'],'date_to'=>['nullable','date','after_or_equal:date_from'],
   'sort'=>['nullable',Rule::in(['name','hire_date','department'])],
   'direction'=>['nullable',Rule::in(['asc','desc'])],'per_page'=>['nullable','integer',Rule::in([5,10,20,50])]
  ]);
  $q=Employee::with(['department:id,name','designation:id,name'])->search($v['search']??null)
   ->inDepartments($v['departments']??[])->inDesignations($v['designations']??[])
   ->employmentStatuses($v['statuses']??[])->hiredBetween($v['date_from']??null,$v['date_to']??null);
  $sort=$v['sort']??'name';$dir=$v['direction']??'asc';
  if($sort==='department')$q->leftJoin('departments','employees.department_id','=','departments.id')->select('employees.*')->orderBy('departments.name',$dir)->orderBy('employees.id');
  elseif($sort==='hire_date')$q->orderBy('hire_date',$dir)->orderBy('id');
  else $q->orderBy('first_name',$dir)->orderBy('last_name',$dir);
  $employees=$q->paginate($v['per_page']??10)->withQueryString();
  $departments=Department::orderBy('name')->get(['id','name']);$designations=Designation::orderBy('name')->get(['id','name']);
  return view('employees.index',compact('employees','departments','designations','v'));
 }
 private function rules($e=null):array{return [
  'employee_code'=>'nullable|string|max:30|unique:employees,employee_code'.($e?','.$e->id:''),
  'first_name'=>'required|string|max:100','last_name'=>'required|string|max:100',
  'email'=>'required|email|unique:employees,email'.($e?','.$e->id:''),'phone'=>'nullable|string|max:30',
  'department_id'=>'required|exists:departments,id','designation_id'=>'required|exists:designations,id',
  'date_of_birth'=>'nullable|date|before:today','hire_date'=>'required|date','salary'=>'required|numeric|min:0','is_active'=>'required|boolean'];}
 public function create(){return view('employees.form',['employee'=>new Employee,'departments'=>Department::orderBy('name')->get(),'designations'=>Designation::orderBy('name')->get()]);}
 public function store(Request $r){$d=$r->validate($this->rules());$d['employee_code']=$d['employee_code']?:'EMP-'.strtoupper(bin2hex(random_bytes(3)));Employee::create($d);return redirect()->route('employees.index')->with('success','Employee created.');}
 public function show(Employee $employee){$employee->load(['department','designation','documents','projects','profile']);return view('employees.show',compact('employee'));}
 public function edit(Employee $employee){return view('employees.form',['employee'=>$employee,'departments'=>Department::orderBy('name')->get(),'designations'=>Designation::orderBy('name')->get()]);}
 public function update(Request $r,Employee $employee){$d=$r->validate($this->rules($employee));if(empty($d['employee_code']))unset($d['employee_code']);$employee->update($d);return redirect()->route('employees.index')->with('success','Employee updated.');}
 public function destroy(Employee $employee){$employee->delete();return back()->with('success','Employee moved to trash.');}
 public function trashed(){$employees=Employee::onlyTrashed()->with(['department','designation'])->latest('deleted_at')->paginate(10);return view('employees.trashed',compact('employees'));}
 public function restore($id){Employee::onlyTrashed()->findOrFail($id)->restore();return back()->with('success','Employee restored.');}
 public function forceDelete($id){Employee::onlyTrashed()->findOrFail($id)->forceDelete();return back()->with('success','Employee permanently deleted.');}
}
