@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;"><div class="container text-center"><h1 class="section-title">Instructors</h1><div class="divider"></div>
<div class="row g-4">
@foreach([['Elena Voss','Oil Painter','https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80'],['Marcus Hale','Drawing','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80'],['Sofia Reyes','Watercolor','https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=600&q=80']] as $i)
<div class="col-md-4"><div class="card card-art"><img src="{{ $i[2] }}" class="card-img-top" style="height:300px;object-fit:cover;"><div class="card-body"><h4 class="serif">{{ $i[0] }}</h4><small class="text-muted">{{ $i[1] }}</small></div></div></div>
@endforeach
</div></div></section>
@endsection
