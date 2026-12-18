<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class RelationshipDemoController extends Controller
{
    public function nPlusOne()
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $employees = Employee::limit(10)->get();
        foreach ($employees as $employee) {
            $employee->department->name; // One extra query per employee: N+1 pattern.
        }
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();
        return view('relationships.demo', ['employees' => $employees, 'queryCount' => $queryCount, 'mode' => 'Lazy loading (N+1 example)']);
    }

    public function eagerLoading()
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $employees = Employee::with(['department', 'designation', 'documents', 'projects'])->limit(10)->get();
        foreach ($employees as $employee) {
            $employee->department?->name;
            $employee->designation?->name;
            $employee->documents->count();
            $employee->projects->count();
        }
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();
        return view('relationships.demo', ['employees' => $employees, 'queryCount' => $queryCount, 'mode' => 'Eager loading']);
    }
}
