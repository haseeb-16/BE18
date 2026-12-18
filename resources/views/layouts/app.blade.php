<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BE18 Query Builder & Filtering</title>
<style>
body{font:15px Arial;background:#f3f4f6;margin:0;color:#222}header{background:#172554;padding:18px}header a{color:white;margin-right:18px;text-decoration:none}main{max-width:1100px;margin:28px auto;background:white;padding:24px;border-radius:8px}table{width:100%;border-collapse:collapse;margin:12px 0}td,th{padding:10px;border-bottom:1px solid #ddd;text-align:left}input,select,textarea{display:block;width:100%;padding:9px;margin:5px 0 14px;box-sizing:border-box}.btn{padding:8px 12px;background:#1d4ed8;color:white;border:0;border-radius:4px;text-decoration:none;cursor:pointer}.danger{background:#b91c1c}.alert{padding:10px;background:#dcfce7;margin:10px 0}.inline{display:inline}
</style></head><body><header>
<a href="{{route('employees.index')}}">Employees</a><a href="{{route('employees.trashed')}}">Trash</a><a href="{{route('departments.index')}}">Departments</a><a href="{{route('designations.index')}}">Designations</a><a href="{{route('projects.index')}}">Projects</a><a href="{{route('relationships.nplusone')}}">N+1 Demo</a><a href="{{route('relationships.eager')}}">Eager Loading</a>
<a href="/query-builder-demo">Query Builder Demo</a></header><main>
@if(session('success'))<p class="alert">{{session('success')}}</p>@endif @if(session('error'))<p class="alert">{{session('error')}}</p>@endif
@if($errors->any())<ul>@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul>@endif
@yield('content')</main></body></html>
