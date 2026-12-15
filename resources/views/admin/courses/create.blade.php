@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container" style="max-width:600px;"><h1 class="section-title">New Course</h1><div class="divider"></div>
<form method="POST" action="{{ route('admin.courses.store') }}">@csrf
<div class="mb-3"><input name="title" class="form-control" placeholder="Title"></div>
<div class="mb-3"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
<div class="mb-3"><input name="price" class="form-control" placeholder="Price"></div>
<div class="mb-3"><input name="level" class="form-control" placeholder="Level"></div>
<button class="btn btn-art">Save</button></form></div></section>
@endsection
