@extends('layouts.app')
@section('content')
<h1>{{ $mode }}</h1>
<p>Employees displayed: {{ $employees->count() }}</p>
<p><b>Queries executed for this page's relationship demonstration: {{ $queryCount }}</b></p>
<p>Lazy loading accesses a relationship inside the loop, which can issue one extra query for each employee. Eager loading retrieves the relationships in a small number of grouped queries using <code>with()</code>.</p>
<table><tr><th>Employee</th><th>Department</th><th>Designation</th><th>Documents</th><th>Projects</th></tr>
@foreach($employees as $employee)
<tr><td>{{ $employee->full_name }}</td><td>{{ $employee->department?->name }}</td><td>{{ $employee->designation?->name }}</td><td>{{ $employee->documents->count() }}</td><td>{{ $employee->projects->count() }}</td></tr>
@endforeach</table>
<p><a href="{{route('relationships.nplusone')}}">Lazy-loading demo</a> | <a href="{{route('relationships.eager')}}">Eager-loading version</a></p>
@endsection
