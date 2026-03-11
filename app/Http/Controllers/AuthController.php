<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Prikaz forme za registraciju
    public function showRegisterForm()
    {
        return view('register'); // ili 'Registracija' ako želiš hrvatski naziv
    }

    // Obrada registracije (POST)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Kreiranje korisnika
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Automatski login
        Auth::login($user);

        return redirect('/dashboard');
    }

    // Prikaz login forme
    public function showLoginForm()
    {
        return view('login'); // ili 'Prijava' ako želiš
    }

    // Obrada login-a (POST)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Pogrešan email ili lozinka.',
        ]);
    }

    // Logout funkcija
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}