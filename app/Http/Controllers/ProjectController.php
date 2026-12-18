<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('employees')->orderBy('name')->get();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load('employees.department', 'employees.designation');
        return view('projects.show', compact('project'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:projects,name',
            'description' => 'nullable|string',
            'status' => 'required|in:planned,active,completed,on-hold',
        ]);
        Project::create($data);
        return back()->with('success', 'Project created.');
    }
}
