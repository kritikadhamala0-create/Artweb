<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
    public function showLogin(){ return view('pages.auth.login'); }
    public function login(Request $r){
        $creds=$r->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($creds)) return redirect()->intended('/dashboard');
        return back()->withErrors(['email'=>'Invalid credentials']);
    }
    public function showRegister(){ return view('pages.auth.register'); }
    public function register(Request $r){
        $data=$r->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:6']);
        $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),'role'=>'student']);
        Auth::login($user);
        return redirect('/dashboard');
    }
    public function logout(){ Auth::logout(); return redirect('/'); }
}
