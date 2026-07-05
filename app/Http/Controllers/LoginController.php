<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginBackend()
    {
        return view('backend.v_login.login', [
            'judul' => 'Login',
        ]);
    }

    public function authenticateBackend(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    // Cek jika role adalah Pelelang/Customer (Role 2)
    if (auth()->user()->role == 2) {
        return redirect('/'); // Arahkan ke halaman depan (Landing Page)
    }

    // Jika Role 0 atau 1 (Admin/SuperAdmin)
    return redirect('/backend/beranda'); // Arahkan ke Dashboard
}
        return back()->with('error', 'Login Gagal');
    }

    public function logoutBackend()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect(route('backend.login'));
    }
}
