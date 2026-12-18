<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;

class EmployeeAssignmentController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_date' => 'required|date',
            'project_role' => 'required|string|max:100',
            'assignment_status' => 'required|in:active,completed,on-hold',
        ]);
        $employee->projects()->syncWithoutDetaching([
            $data['project_id'] => [
                'assigned_date' => $data['assigned_date'],
                'project_role' => $data['project_role'],
                'assignment_status' => $data['assignment_status'],
            ],
        ]);
        return back()->with('success', 'Project assignment saved.');
    }

    public function destroy(Employee $employee, Project $project)
    {
        $employee->projects()->detach($project->id);
        return back()->with('success', 'Project assignment removed.');
    }
}
