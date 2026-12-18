@extends('layouts.app')
@section('content')
<h1>{{ $department->name }}</h1><p>{{ $department->description }}</p>
<h2>Employees in this department</h2>
<table><tr><th>Name</th><th>Email</th><th>Designation</th><th>Details</th></tr>
@forelse($department->employees as $employee)
<tr><td>{{ $employee->full_name }}</td><td>{{ $employee->email }}</td><td>{{ $employee->designation?->name }}</td><td><a href="{{route('employees.show',$employee)}}">View</a></td></tr>
@empty<tr><td colspan="4">No employees in this department.</td></tr>@endforelse</table>
<p><a href="{{route('departments.index')}}">Back to departments</a></p>
@endsection
