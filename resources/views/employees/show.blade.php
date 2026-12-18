@extends('layouts.app')
@section('content')
<h1>{{ $employee->full_name }}</h1>
<p><b>Email:</b> {{ $employee->email }} | <b>Phone:</b> {{ $employee->phone ?: '—' }}</p>
<p><b>Department:</b> {{ $employee->department?->name ?? '—' }} | <b>Designation:</b> {{ $employee->designation?->name ?? '—' }}</p>
<p><b>Hire date:</b> {{ $employee->hire_date?->format('d M Y') }} | <b>Salary:</b> {{ $employee->salary }}</p>

<h2>Documents (hasMany)</h2>
@if($employee->documents->isEmpty())<p>No documents recorded.</p>@else
<ul>@foreach($employee->documents as $doc)<li>{{ $doc->title ?? $doc->document_name ?? 'Employee document' }}</li>@endforeach</ul>@endif

<h2>Assigned Projects (belongsToMany + pivot fields)</h2>
<table><tr><th>Project</th><th>Assigned date</th><th>Role</th><th>Status</th><th>Action</th></tr>
@forelse($employee->projects as $project)
<tr><td><a href="{{route('projects.show',$project)}}">{{ $project->name }}</a></td><td>{{ $project->pivot->assigned_date }}</td><td>{{ $project->pivot->project_role }}</td><td>{{ $project->pivot->assignment_status }}</td><td>
<form class="inline" method="POST" action="{{route('employees.assignments.destroy',[$employee,$project])}}">@csrf @method('DELETE')<button class="btn danger">Remove</button></form>
</td></tr>
@empty<tr><td colspan="5">No project assignments.</td></tr>@endforelse</table>

<h3>Assign a project</h3>
<form method="POST" action="{{route('employees.assignments.store',$employee)}}">@csrf
<label>Project</label><select name="project_id" required>@foreach(\App\Models\Project::orderBy('name')->get() as $project)<option value="{{$project->id}}">{{$project->name}}</option>@endforeach</select>
<label>Assigned date</label><input type="date" name="assigned_date" required value="{{date('Y-m-d')}}">
<label>Project role</label><input name="project_role" required placeholder="e.g. Backend Developer">
<label>Assignment status</label><select name="assignment_status"><option value="active">Active</option><option value="completed">Completed</option><option value="on-hold">On hold</option></select>
<button class="btn">Assign project</button></form>
<p><a href="{{route('employees.index')}}">Back to employees</a></p>
@endsection
