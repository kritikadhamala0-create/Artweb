@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container"><h1 class="section-title">Admin Dashboard</h1><div class="divider"></div>
<div class="row g-3"><div class="col-md-3"><div class="card card-art p-3"><div class="stat">{{ $stats['users'] }}</div><small>Users</small></div></div><div class="col-md-3"><div class="card card-art p-3"><div class="stat">{{ $stats['courses'] }}</div><small>Courses</small></div></div><div class="col-md-3"><div class="card card-art p-3"><div class="stat">{{ $stats['enrollments'] }}</div><small>Enrollments</small></div></div><div class="col-md-3"><div class="card card-art p-3"><div class="stat">{{ $stats['payments'] }}</div><small>Payments</small></div></div></div>
<p class="mt-4"><a href="{{ route('admin.courses.index') }}" class="btn btn-art">Manage Courses</a></p></div></section>
@endsection
