<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $courses = [
        ['title'=>'Classical Drawing','level'=>'Beginner','price'=>'$240','desc'=>'Master proportion, light and shadow with graphite and charcoal.','img'=>'https://images.unsplash.com/photo-1515405295579-ba7b45403062?auto=format&fit=crop&w=800&q=80'],
        ['title'=>'Oil Painting','level'=>'Intermediate','price'=>'$320','desc'=>'Layer color, texture and mood on canvas with traditional oils.','img'=>'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=800&q=80'],
        ['title'=>'Watercolor Landscapes','level'=>'All Levels','price'=>'$280','desc'=>'Capture atmosphere and light in flowing, luminous washes.','img'=>'https://images.unsplash.com/photo-1547891654-e66ed7ebb968?auto=format&fit=crop&w=800&q=80'],
        ['title'=>'Sculpture & Form','level'=>'Advanced','price'=>'$400','desc'=>'Shape clay and plaster into expressive three-dimensional work.','img'=>'https://images.unsplash.com/photo-1561214115-f2f134cc4912?auto=format&fit=crop&w=800&q=80'],
        ['title'=>'Portrait Studio','level'=>'Intermediate','price'=>'$360','desc'=>'Study anatomy, expression and character in live sessions.','img'=>'https://images.unsplash.com/photo-1578301978693-85fa9c0320b9?auto=format&fit=crop&w=800&q=80'],
        ['title'=>'Mixed Media','level'=>'All Levels','price'=>'$260','desc'=>'Combine collage, ink and acrylic for bold contemporary pieces.','img'=>'https://images.unsplash.com/photo-1541961017774-22349e4a1262?auto=format&fit=crop&w=800&q=80'],
    ];
    $instructors = [
        ['name'=>'Elena Voss','role'=>'Founder & Oil Painter','bio'=>'Trained in Florence; 15 years teaching classical painting.','img'=>'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80'],
        ['name'=>'Marcus Hale','role'=>'Drawing & Anatomy','bio'=>'Illustrator and atelier instructor focused on fundamentals.','img'=>'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80'],
        ['name'=>'Sofia Reyes','role'=>'Watercolor Artist','bio'=>'Award-winning watercolorist known for luminous landscapes.','img'=>'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=600&q=80'],
    ];
    $gallery = [
        'https://images.unsplash.com/photo-1549887534-1541e9326642?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1578926375605-eaf7559b1458?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1579783900882-c0d3dad76d0e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1545989253-02cc28579a26?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1501084817091-a4f3d1d19e07?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1531913764164-f85c52d07d34?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1554188248-986adbb73be4?auto=format&fit=crop&w=600&q=80',
    ];
    $testimonials = [
        ['text'=>'The atelier transformed how I see light and color. Patient, inspiring instructors.','name'=>'Daniel K.','course'=>'Oil Painting','img'=>'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=120&q=80'],
        ['text'=>'I started as a complete beginner and now sell my own work. Life-changing.','name'=>'Priya M.','course'=>'Mixed Media','img'=>'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=120&q=80'],
        ['text'=>'Small classes, real feedback, beautiful studio. Highly recommended.','name'=>'Tom L.','course'=>'Portrait Studio','img'=>'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=120&q=80'],
    ];
    return view('home', compact('courses','instructors','gallery','testimonials'));
});

Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/courses', fn() => view('pages.courses.index'))->name('courses.index');
Route::get('/courses/{slug}', fn($slug) => view('pages.courses.show', ['slug'=>$slug]))->name('courses.show');
Route::get('/schedule', fn() => view('pages.schedule'))->name('schedule');
Route::get('/instructors', fn() => view('pages.instructors'))->name('instructors');
Route::get('/gallery', fn() => view('pages.gallery'))->name('gallery');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');
Route::get('/faq', fn() => view('pages.faq'))->name('faq');
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
});
Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {
    Route::resource('courses', CourseController::class)->names('admin.courses');
});
