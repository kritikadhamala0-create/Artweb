@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container"><h1 class="section-title">Manage Courses</h1><div class="divider"></div><a href="{{ route('admin.courses.create') }}" class="btn btn-art mb-3">New Course</a>
<table class="table"><thead><tr><th>Title</th><th>Price</th><th>Actions</th></tr></thead><tbody>@foreach($courses as $c)<tr><td>{{ $c->title }}</td><td>{{ $c->price }}</td><td><a href="{{ route('admin.courses.edit',$c) }}" class="btn btn-sm btn-outline-art">Edit</a> <form method="POST" action="{{ route('admin.courses.destroy',$c) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach</tbody></table></div></section>
@endsection
