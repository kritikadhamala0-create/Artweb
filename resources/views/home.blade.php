@extends('layouts.app')
@section('content')
<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <span class="badge badge-art mb-3">Premium Art Studio</span>
                <h1 class="text-white">Where Imagination Meets Mastery</h1>
                <p class="lead mt-3 mb-4" style="max-width:560px;">Discover classical drawing, oil painting, watercolor and sculpture in a warm, inspiring atelier led by working artists.</p>
                <a href="#courses" class="btn btn-art me-2">Explore Courses</a>
                <a href="#gallery" class="btn btn-outline-light" style="border-radius:0;padding:11px 33px;">View Gallery</a>
            </div>
        </div>
        <div class="row mt-5 g-3 text-white">
            <div class="col-4 col-md-3"><div class="stat">12+</div><small>Years Teaching</small></div>
            <div class="col-4 col-md-3"><div class="stat">48</div><small>Courses</small></div>
            <div class="col-4 col-md-3"><div class="stat">1.2k</div><small>Students</small></div>
        </div>
    </div>
</section>

<!-- About -->
<section id="about" class="section" style="background:var(--white);">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&w=900&q=80" class="img-fluid" alt="Studio">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title">Our Atelier</h2>
                <div class="divider" style="margin:18px 0;"></div>
                <p class="text-muted">Founded in 2012, Art Class is a sanctuary for creative minds. We blend classical techniques with contemporary vision, offering intimate class sizes and personalized mentorship in a light-filled studio.</p>
                <p class="text-muted">Whether you are picking up a brush for the first time or refining a lifelong practice, our instructors guide you with patience, rigor and joy.</p>
                <a href="#enroll" class="btn btn-art mt-3">Join the Studio</a>
            </div>
        </div>
    </div>
</section>

<!-- Courses -->
<section id="courses" class="section">
    <div class="container text-center">
        <h2 class="section-title">Featured Courses</h2>
        <p class="section-sub">Curated programs for every skill level, from beginner fundamentals to advanced masterclasses.</p>
        <div class="row g-4">
            @foreach($courses as $c)
            <div class="col-md-6 col-lg-4">
                <div class="card card-art h-100">
                    <img src="{{ $c['img'] }}" class="card-img-top" alt="{{ $c['title'] }}">
                    <div class="card-body p-4 text-start">
                        <span class="badge badge-art mb-2">{{ $c['level'] }}</span>
                        <h4 class="serif">{{ $c['title'] }}</h4>
                        <p class="text-muted small">{{ $c['desc'] }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <strong>{{ $c['price'] }}</strong>
                            <a href="#" class="btn btn-outline-art btn-sm">Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Instructors -->
<section id="instructors" class="section" style="background:var(--white);">
    <div class="container text-center">
        <h2 class="section-title">Meet Our Instructors</h2>
        <p class="section-sub">Working artists and educators passionate about sharing their craft.</p>
        <div class="row g-4">
            @foreach($instructors as $i)
            <div class="col-md-4">
                <div class="card card-art border-0">
                    <img src="{{ $i['img'] }}" class="card-img-top" alt="{{ $i['name'] }}" style="height:320px;">
                    <div class="card-body p-4">
                        <h4 class="serif mb-0">{{ $i['name'] }}</h4>
                        <small class="text-muted">{{ $i['role'] }}</small>
                        <p class="text-muted small mt-2">{{ $i['bio'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery -->
<section id="gallery" class="section">
    <div class="container text-center">
        <h2 class="section-title">Artwork Gallery</h2>
        <p class="section-sub">A glimpse of student and instructor work created in our studio.</p>
        <div class="row g-3 gallery">
            @foreach($gallery as $g)
            <div class="col-6 col-md-4 col-lg-3">
                <img src="{{ $g }}" alt="Artwork">
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="section" style="background:var(--white);">
    <div class="container text-center">
        <h2 class="section-title">What Students Say</h2>
        <p class="section-sub">Stories from our creative community.</p>
        <div class="row g-4">
            @foreach($testimonials as $t)
            <div class="col-md-4">
                <div class="card card-art h-100 p-4 text-start">
                    <p class="quote mb-3">“{{ $t['text'] }}”</p>
                    <div class="d-flex align-items-center mt-auto">
                        <img src="{{ $t['img'] }}" class="rounded-circle me-3" width="48" height="48" style="object-fit:cover;" alt="">
                        <div>
                            <strong>{{ $t['name'] }}</strong><br>
                            <small class="text-muted">{{ $t['course'] }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Enroll CTA -->
<section id="enroll" class="section text-center" style="background:var(--beige);">
    <div class="container">
        <h2 class="section-title">Ready to Create?</h2>
        <p class="section-sub">Reserve your seat in the next cohort. Limited spots available.</p>
        <a href="#" class="btn btn-art">Enroll Today</a>
    </div>
</section>
@endsection
