@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container text-center"><h1 class="section-title">Gallery</h1><div class="divider"></div><div class="row g-3 gallery">
@foreach(['https://images.unsplash.com/photo-1549887534-1541e9326642?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1578926375605-eaf7559b1458?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1579783900882-c0d3dad76d0e?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1545989253-02cc28579a26?auto=format&fit=crop&w=600&q=80'] as $g)
<div class="col-6 col-md-3"><img src="{{ $g }}" alt=""></div>
@endforeach
</div></div></section>
@endsection
