@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container"><h1 class="section-title text-center">FAQ</h1><div class="divider"></div>
<div class="accordion" id="faq"><div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#q1">Do I need experience?</button></h2><div id="q1" class="accordion-collapse collapse show"><div class="accordion-body">No, beginners welcome.</div></div></div>
<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q2">Are materials included?</button></h2><div id="q2" class="accordion-collapse collapse"><div class="accordion-body">Yes, all materials provided.</div></div></div></div></div></section>
@endsection
