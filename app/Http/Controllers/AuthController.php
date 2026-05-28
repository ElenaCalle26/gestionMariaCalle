<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // MOSTRAR LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // INICIAR SESION
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // SI ES ADMIN
            if (Auth::user()->role == 'admin') {

                return redirect()->route('admin.dashboard');
            }

            // SI ES USER
            return redirect()->route('user.profile');
        }

        return back()->withErrors([
            'error' => 'Usuario o contraseña incorrectos'
        ]);
    }

    // CERRAR SESION
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}