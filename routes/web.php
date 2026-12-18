<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeAssignmentController;
use App\Http\Controllers\RelationshipDemoController;
use App\Http\Controllers\QueryBuilderDemoController;

Route::get('/', fn()=>redirect()->route('employees.index'));
Route::get('/employees/trash',[EmployeeController::class,'trashed'])->name('employees.trashed');
Route::patch('/employees/{id}/restore',[EmployeeController::class,'restore'])->name('employees.restore');
Route::delete('/employees/{id}/force',[EmployeeController::class,'forceDelete'])->name('employees.forceDelete');
Route::resource('employees',EmployeeController::class);
Route::resource('departments',DepartmentController::class);
Route::resource('designations',DesignationController::class)->except('show');

Route::get('/projects',[ProjectController::class,'index'])->name('projects.index');
Route::post('/projects',[ProjectController::class,'store'])->name('projects.store');
Route::get('/projects/{project}',[ProjectController::class,'show'])->name('projects.show');
Route::post('/employees/{employee}/assignments',[EmployeeAssignmentController::class,'store'])->name('employees.assignments.store');
Route::delete('/employees/{employee}/assignments/{project}',[EmployeeAssignmentController::class,'destroy'])->name('employees.assignments.destroy');

Route::get('/relationships/n-plus-one',[RelationshipDemoController::class,'nPlusOne'])->name('relationships.nplusone');
Route::get('/relationships/eager-loading',[RelationshipDemoController::class,'eagerLoading'])->name('relationships.eager');

Route::get('/query-builder-demo', [QueryBuilderDemoController::class, 'index'])->name('query-builder.demo');
