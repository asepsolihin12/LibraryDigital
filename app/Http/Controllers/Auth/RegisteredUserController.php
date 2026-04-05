<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // HALAMAN REGISTER
    public function create(): View
    {
        return view('auth.register');
    }

    // PROSES REGISTER
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['required'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // 🔥 REDIRECT SESUAI ROLE
        if ($user->role == 'anggota') {
            return redirect('/anggota');
        } elseif ($user->role == 'petugas') {
            return redirect('/petugas');
        } elseif ($user->role == 'kepala') {
            return redirect('/kepalaperpustakaan');
        }

        return redirect('/dashboard');
    }
}