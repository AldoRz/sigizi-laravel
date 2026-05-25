<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginPage()
{
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role === 'bidan') {
            return redirect()->route('bidan.dashboard');
        }

        if (auth()->user()->role === 'orang_tua') {
            return redirect()->route('orangtua.dashboard');
        }
    }

    return view('auth.login');
}

    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required|in:admin,bidan,orang_tua',
            'login_id' => 'required',
            'password' => 'required',
        ]);

        $field = 'username';

        if ($request->role === 'orang_tua') {
            $field = 'nik';
        } elseif ($request->role === 'bidan') {
            $field = 'nip';
        } elseif ($request->role === 'admin') {
            $field = 'username';
        }

        $credentials = [
            $field => $request->login_id,
            'password' => $request->password,
            'role' => $request->role,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

                    if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->role === 'bidan') {
                return redirect()->route('bidan.dashboard');
            }

            if (Auth::user()->role === 'orang_tua') {
                return redirect()->route('orangtua.dashboard');
            }

            return redirect()->route('login')->with('error', 'Role tidak dikenali.');
        }

        return back()->with('error', 'Login gagal. Periksa data login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}