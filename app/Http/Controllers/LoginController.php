<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function welcome_selection()
    {
        return view('welcome');
    }

    /**
     * Handle logout untuk semua guard (club, admin, institution)
     */
    public function logout(Request $request)
    {
        // Cek guard mana yang sedang login dan logout
        if (Auth::guard('club')->check()) {
            Auth::guard('club')->logout();
        } elseif (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('institution')->check()) {
            Auth::guard('institution')->logout();
        } elseif (Auth::guard('super_admin')->check()) {
            Auth::guard('super_admin')->logout();
        } else {
            Auth::logout();
        }

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.selection')->with('success', 'Logout berhasil');
    }

    public function Welcome()
    {
        return view('welcome');
    }
}