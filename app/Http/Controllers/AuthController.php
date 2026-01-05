<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect to intended URL if present (user tried to access protected page)
            $intended = session()->pull('url.intended');
            if ($intended) {
                return redirect()->to($intended);
            }

            // Redirect based on role
            $user = Auth::user();
            if ($user && $user->role === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Login berhasil!');
            }

            return redirect('/pesan')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
