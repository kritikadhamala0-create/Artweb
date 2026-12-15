<?php
namespace App\Http\Controllers;
use App\Models\Course; use App\Models\User; use App\Models\Enrollment; use App\Models\Payment;
class DashboardController extends Controller {
    public function index() {
        $user=auth()->user();
        if($user->role==='admin') return view('dashboards.admin', ['stats'=>['users'=>User::count(),'courses'=>Course::count(),'enrollments'=>Enrollment::count(),'payments'=>Payment::count()]]);
        if($user->role==='instructor') return view('dashboards.instructor');
        return view('dashboards.student');
    }
}
