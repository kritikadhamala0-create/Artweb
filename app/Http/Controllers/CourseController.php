<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
class CourseController extends Controller {
    public function index(){ return view('admin.courses.index', ['courses'=>Course::all()]); }
    public function create(){ return view('admin.courses.create'); }
    public function store(Request $r){ Course::create($r->only('title','description','price','level')); return redirect()->route('admin.courses.index'); }
    public function edit(Course $course){ return view('admin.courses.edit', compact('course')); }
    public function update(Request $r, Course $course){ $course->update($r->only('title','description','price','level')); return redirect()->route('admin.courses.index'); }
    public function destroy(Course $course){ $course->delete(); return redirect()->route('admin.courses.index'); }
}
