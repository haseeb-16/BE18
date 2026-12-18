<?php
namespace App\Http\Controllers;
use App\Models\Designation;
use Illuminate\Http\Request;
class DesignationController extends Controller {
 public function index(Request $r){$designations=Designation::withCount('employees')->search($r->input('search'))->orderBy('name')->paginate(10);return view('lookup.index',['items'=>$designations,'type'=>'designations']);}
 public function create(){return view('lookup.form',['item'=>new Designation,'type'=>'designations']);}
 public function store(Request $r){Designation::create($r->validate(['name'=>'required|string|max:150|unique:designations,name','description'=>'nullable|string']));return redirect()->route('designations.index')->with('success','Designation created.');}
 public function edit(Designation $designation){return view('lookup.form',['item'=>$designation,'type'=>'designations']);}
 public function update(Request $r,Designation $designation){$designation->update($r->validate(['name'=>'required|string|max:150|unique:designations,name,'.$designation->id,'description'=>'nullable|string']));return redirect()->route('designations.index')->with('success','Designation updated.');}
 public function destroy(Designation $designation){if($designation->employees()->exists())return back()->with('error','Reassign employees before deleting this designation.');$designation->delete();return back()->with('success','Designation deleted.');}
}
