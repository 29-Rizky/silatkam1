<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function daftar(Request $r) {
        $data = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:8']);
        Auth::login(User::create($data));
        $r->session()->regenerate();
        return redirect('/');
    }
    public function masuk(Request $r) {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($data)) return back()->withErrors('Email atau password salah.')->withInput();
        $r->session()->regenerate();
        return redirect()->intended('/');
    }
    public function keluar(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
}
