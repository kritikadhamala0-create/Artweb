@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container" style="max-width:600px;"><h1 class="section-title">Edit Course</h1><div class="divider"></div>
<form method="POST" action="{{ route('admin.courses.update',$course) }}">@csrf @method('PUT')
<div class="mb-3"><input name="title" value="{{ $course->title }}" class="form-control"></div>
<div class="mb-3"><textarea name="description" class="form-control">{{ $course->description }}</textarea></div>
<div class="mb-3"><input name="price" value="{{ $course->price }}" class="form-control"></div>
<div class="mb-3"><input name="level" value="{{ $course->level }}" class="form-control"></div>
<button class="btn btn-art">Update</button></form></div></section>
@endsection
