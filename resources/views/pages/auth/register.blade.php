@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container" style="max-width:420px;"><h1 class="section-title text-center">Register</h1><div class="divider"></div>
<form method="POST" action="{{ route('register') }}">@csrf<div class="mb-3"><input class="form-control" name="name" placeholder="Name"></div><div class="mb-3"><input class="form-control" name="email" placeholder="Email"></div><div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password"></div><button class="btn btn-art w-100">Create Account</button></form></div></section>
@endsection
