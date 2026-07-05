<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // 1. Menampilkan halaman form pendaftaran
    public function showRegistrationForm()
    {
        return view('frontend.register'); // Sesuaikan dengan lokasi file blade Anda nanti
    }

    // 2. Memproses data pendaftaran
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            // Pastikan mengecek keunikan email di tabel 'user'
            'email' => 'required|string|email|max:255|unique:user,email', 
            'hp' => 'required|string|max:13',
            'password' => 'required|string|min:6|confirmed', // butuh input password_confirmation
        ], [
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.'
        ]);

        // Simpan ke database dengan Role = 2 (Customer)
        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'hp' => $request->hp,
            'password' => Hash::make($request->password),
            'role' => 3,    // OTOMATIS JADI CUSTOMER/PELELANG
            'status' => 1,  // OTOMATIS AKTIF
        ]);

        // Langsung login-kan user setelah berhasil daftar
        Auth::login($user);

        // Lempar ke halaman depan
        return redirect('/')->with('success', 'Pendaftaran berhasil! Selamat datang di LelangKu.');
    }
}