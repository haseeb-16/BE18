@extends('layouts.app')
@section('content')
<h1>Projects</h1>
<table><tr><th>Project</th><th>Status</th><th>Employees assigned</th><th></th></tr>
@forelse($projects as $project)<tr><td>{{ $project->name }}</td><td>{{ $project->status }}</td><td>{{ $project->employees_count }}</td><td><a href="{{route('projects.show',$project)}}">View</a></td></tr>
@empty<tr><td colspan="4">No projects yet.</td></tr>@endforelse</table>
<h2>Create project</h2>
<form method="POST" action="{{route('projects.store')}}">@csrf
<label>Name</label><input name="name" required>
<label>Description</label><textarea name="description"></textarea>
<label>Status</label><select name="status"><option>planned</option><option>active</option><option>completed</option><option>on-hold</option></select>
<button class="btn">Create project</button></form>
@endsection
