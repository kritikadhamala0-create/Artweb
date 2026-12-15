@extends('layouts.app')
@section('content')
<section class="section" style="padding-top:120px;">
    <div class="container text-center">
        <h1 class="section-title">Courses</h1>
        <div class="divider"></div>
        <p class="section-sub">Explore our curated programs.</p>
        <div class="row g-4">
            @php
            $courses = [
                ['title'=>'Classical Drawing','level'=>'Beginner','price'=>'$240','desc'=>'Master proportion, light and shadow.','img'=>'https://images.unsplash.com/photo-1515405295579-ba7b45403062?auto=format&fit=crop&w=800&q=80','slug'=>'classical-drawing'],
                ['title'=>'Oil Painting','level'=>'Intermediate','price'=>'$320','desc'=>'Layer color, texture and mood.','img'=>'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=800&q=80','slug'=>'oil-painting'],
                ['title'=>'Watercolor Landscapes','level'=>'All Levels','price'=>'$280','desc'=>'Flowing, luminous washes.','img'=>'https://images.unsplash.com/photo-1547891654-e66ed7ebb968?auto=format&fit=crop&w=800&q=80','slug'=>'watercolor'],
            ];
            @endphp
            @foreach($courses as $c)
            <div class="col-md-6 col-lg-4">
                <x-course-card :title="$c['title']" :level="$c['level']" :price="$c['price']" :desc="$c['desc']" :img="$c['img']" :slug="$c['slug']" />
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
