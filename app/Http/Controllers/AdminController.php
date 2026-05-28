<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // DASHBOARD
    public function index()
    {
        $users = User::all();
        return view('admin.dashboard', compact('users'));
    }

    // FORM CREAR
    public function create()
    {
        return view('admin.create');
    }

    // GUARDAR USUARIO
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

        return redirect('/admin/dashboard');
    }

    // FORM EDITAR
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/admin/dashboard');
    }

    // ELIMINAR
    public function destroy(User $user)
    {
        if ($user->id == Auth::id()) {
            return back()->withErrors(['error' => 'No puedes eliminarte a ti mismo']);
        }

        $user->delete();

        return back();
    }
}