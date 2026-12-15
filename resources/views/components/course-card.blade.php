@props(['title','level','price','desc','img','slug'=>'#'])
<div class="card card-art h-100">
    <img src="{{ $img }}" class="card-img-top" alt="{{ $title }}">
    <div class="card-body p-4 text-start">
        <span class="badge badge-art mb-2">{{ $level }}</span>
        <h4 class="serif">{{ $title }}</h4>
        <p class="text-muted small">{{ $desc }}</p>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <strong>{{ $price }}</strong>
            <a href="{{ $slug === '#' ? '#' : route('courses.show',$slug) }}" class="btn btn-outline-art btn-sm">Details</a>
        </div>
    </div>
</div>
