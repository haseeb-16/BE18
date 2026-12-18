<?php
namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(){ $departments=Department::withCount('employees')->orderBy('name')->get(); return view('departments.index',['items'=>$departments]); }
    public function create(){ return view('lookup.form',['item'=>new Department,'type'=>'Department']); }
    public function store(Request $r){ $r->validate(['name'=>'required|string|max:100|unique:departments,name','description'=>'nullable|string']); Department::create($r->only('name','description')); return redirect()->route('departments.index')->with('success','Department created.'); }
    public function show(Department $department){ $department->load('employees.designation'); return view('departments.show',compact('department')); }
    public function edit(Department $department){ return view('lookup.form',['item'=>$department,'type'=>'Department']); }
    public function update(Request $r,Department $department){ $r->validate(['name'=>'required|string|max:100|unique:departments,name,'.$department->id,'description'=>'nullable|string']); $department->update($r->only('name','description')); return redirect()->route('departments.index')->with('success','Department updated.'); }
    public function destroy(Department $department){ if($department->employees()->exists()) return back()->with('error','Cannot delete a department that has employees.'); $department->delete(); return back()->with('success','Department deleted.'); }
}
