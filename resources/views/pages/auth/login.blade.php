@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container" style="max-width:420px;"><h1 class="section-title text-center">Login</h1><div class="divider"></div>
<form method="POST" action="{{ route('login') }}">@csrf<div class="mb-3"><input class="form-control" name="email" placeholder="Email"></div><div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password"></div><button class="btn btn-art w-100">Sign In</button></form>
<p class="text-center mt-3 small">No account? <a href="{{ route('register') }}">Register</a></p></div></section>
@endsection
