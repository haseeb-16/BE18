@extends('layouts.app')
@section('content')
<h1>Query Builder Demonstration</h1><p>These reports use <code>DB::table()</code>.</p>
<h2>Aggregates</h2><ul><li>Total current employees: {{ $totalEmployees }}</li><li>Average salary: {{ number_format((float)$averageSalary,2) }}</li><li>Grouped name OR email matches: {{ $sampleSearch }}</li><li>Active employees using <code>when()</code>: {{ $activeCount }}</li></ul>
<h2>Employees per department</h2><table><tr><th>Department</th><th>Count</th></tr>@foreach($departmentCounts as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->employee_count }}</td></tr>@endforeach</table>
<h2>Joined employee listing</h2><table><tr><th>Code</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Hire date</th></tr>@foreach($employees as $e)<tr><td>{{ $e->employee_code }}</td><td>{{ $e->first_name }} {{ $e->last_name }}</td><td>{{ $e->email }}</td><td>{{ $e->department_name }}</td><td>{{ $e->designation_name }}</td><td>{{ $e->hire_date }}</td></tr>@endforeach</table>
@endsection
