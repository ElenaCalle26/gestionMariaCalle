<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // MOSTRAR DASHBOARD
    public function index()
    {
        $users = User::all();

        return view('admin.dashboard', compact('users'));
    }

    // CREAR USUARIO
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|unique:users',
            'password' => 'required|min:4',
            'role' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Usuario creado correctamente');
    }

    // ELIMINAR USUARIO
    public function destroy(User $user)
    {
        if ($user->id == Auth::id()) {

            return back()->withErrors([
                'error' => 'No puedes eliminar tu propia cuenta'
            ]);
        }

        $user->delete();

        return back()->with('success', 'Usuario eliminado');
    }
}