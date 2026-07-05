<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Handle the user logout.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // 1. Log out pengguna dari guard 'web'
        Auth::guard('web')->logout();

        // 2. Membatalkan sesi pengguna saat ini
        $request->session()->invalidate();

        // 3. Meregenerasi token CSRF sesi
        $request->session()->regenerateToken();

        // 4. MENGARAHKAN PENGGUNA KE ROOT PATH ('/')
        return redirect('/'); 
    }
}