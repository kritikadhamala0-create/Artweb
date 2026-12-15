@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;">
    <div class="container">
        <h1 class="section-title">{{ ucwords(str_replace('-',' ',$slug)) }}</h1>
        <div class="divider" style="margin:18px 0;"></div>
        <div class="row g-5">
            <div class="col-lg-6"><img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=900&q=80" class="img-fluid" alt=""></div>
            <div class="col-lg-6">
                <p class="text-muted">A comprehensive program covering fundamentals and advanced techniques. Includes materials, mentorship and final exhibition.</p>
                <ul class="list-unstyled">
                    <li><strong>Duration:</strong> 8 weeks</li>
                    <li><strong>Schedule:</strong> Tue & Thu, 6-9 PM</li>
                    <li><strong>Price:</strong> $320</li>
                    <li><strong>Instructor:</strong> Elena Voss</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-art mt-3">Enroll</a>
            </div>
        </div>
    </div>
</section>
@endsection
