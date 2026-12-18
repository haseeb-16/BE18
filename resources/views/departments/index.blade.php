@extends('layouts.app')
@section('content')
<h1>Departments</h1>
<p><a class="btn" href="{{route('departments.create')}}">Add department</a></p>
<table><tr><th>Name</th><th>Employees</th><th>Action</th></tr>
@forelse($items as $department)
<tr><td>{{ $department->name }}</td><td>{{ $department->employees_count }}</td><td><a href="{{route('departments.show',$department)}}">View employees</a> | <a href="{{route('departments.edit',$department)}}">Edit</a>
<form class="inline" method="POST" action="{{route('departments.destroy',$department)}}">@csrf @method('DELETE')<button class="btn danger">Delete</button></form></td></tr>
@empty<tr><td colspan="3">No departments found.</td></tr>@endforelse</table>
@endsection
