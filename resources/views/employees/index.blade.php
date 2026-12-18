@extends('layouts.app')
@section('content')
<h1>Advanced Employee Listing</h1><p>Hold Ctrl (Windows) to select multiple values in a filter.</p>
<form method="GET" action="{{ route('employees.index') }}">
<label>Search name, email, or employee code</label><input name="search" value="{{ $v['search']??'' }}" placeholder="Name, email, or EMP-00001">
<label>Departments (multiple)</label><select name="departments[]" multiple size="4">@foreach($departments as $d)<option value="{{ $d->id }}" @selected(in_array($d->id,array_map('intval',$v['departments']??[])))>{{ $d->name }}</option>@endforeach</select>
<label>Designations (multiple)</label><select name="designations[]" multiple size="4">@foreach($designations as $d)<option value="{{ $d->id }}" @selected(in_array($d->id,array_map('intval',$v['designations']??[])))>{{ $d->name }}</option>@endforeach</select>
<label>Employment status (multiple)</label><select name="statuses[]" multiple size="2"><option value="active" @selected(in_array('active',$v['statuses']??[]))>Active</option><option value="inactive" @selected(in_array('inactive',$v['statuses']??[]))>Inactive</option></select>
<label>Joining date from</label><input type="date" name="date_from" value="{{ $v['date_from']??'' }}"><label>Joining date to</label><input type="date" name="date_to" value="{{ $v['date_to']??'' }}">
<label>Sort by</label><select name="sort"><option value="name" @selected(($v['sort']??'name')==='name')>Name</option><option value="hire_date" @selected(($v['sort']??'')==='hire_date')>Joining date</option><option value="department" @selected(($v['sort']??'')==='department')>Department</option></select>
<label>Direction</label><select name="direction"><option value="asc" @selected(($v['direction']??'asc')==='asc')>Ascending</option><option value="desc" @selected(($v['direction']??'')==='desc')>Descending</option></select>
<label>Rows per page</label><select name="per_page">@foreach([5,10,20,50] as $n)<option value="{{ $n }}" @selected((int)($v['per_page']??10)===$n)>{{ $n }}</option>@endforeach</select>
<button class="btn">Apply filters</button> <a class="btn" href="{{ route('employees.index') }}">Clear filters</a></form>
<p>Showing {{ $employees->firstItem()??0 }}–{{ $employees->lastItem()??0 }} of {{ $employees->total() }} employees.</p>
<table><tr><th>Code</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Joining date</th><th>Status</th><th>Actions</th></tr>
@forelse($employees as $e)<tr><td>{{ $e->employee_code }}</td><td>{{ $e->full_name }}</td><td>{{ $e->email }}</td><td>{{ $e->department?->name }}</td><td>{{ $e->designation?->name }}</td><td>{{ $e->hire_date?->format('d M Y') }}</td><td>{{ $e->is_active?'Active':'Inactive' }}</td><td><a href="{{ route('employees.show',$e) }}">View</a> | <a href="{{ route('employees.edit',$e) }}">Edit</a><form style="display:inline" method="POST" action="{{ route('employees.destroy',$e) }}">@csrf @method('DELETE')<button class="btn danger">Delete</button></form></td></tr>
@empty<tr><td colspan="8">No employees match these filters.</td></tr>@endforelse</table>{{ $employees->links() }}
@endsection
