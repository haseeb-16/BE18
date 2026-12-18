@extends('layouts.app')
@section('content')
<h1>{{ $project->name }}</h1><p>{{ $project->description }}</p><p>Status: {{ $project->status }}</p>
<h2>Employees assigned</h2>
<table><tr><th>Employee</th><th>Department</th><th>Designation</th><th>Role</th><th>Assigned date</th><th>Status</th></tr>
@forelse($project->employees as $employee)
<tr><td><a href="{{route('employees.show',$employee)}}">{{ $employee->full_name }}</a></td><td>{{ $employee->department?->name }}</td><td>{{ $employee->designation?->name }}</td><td>{{ $employee->pivot->project_role }}</td><td>{{ $employee->pivot->assigned_date }}</td><td>{{ $employee->pivot->assignment_status }}</td></tr>
@empty<tr><td colspan="6">No employees assigned.</td></tr>@endforelse</table>
<a href="{{route('projects.index')}}">Back to projects</a>
@endsection
