<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'nullable',
        ]);

        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Ces identifiants ne correspondent pas à nos enregistrements.']);
        }

        if ($user->first_login) {
            if ($request->has('password') && $request->filled('password')) {
                return view('auth.first-login', ['user' => $user]);
            }
            return view('auth.first-login', ['user' => $user]);
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isProfesseur()) {
                return redirect()->route('professeur.dashboard');
            } elseif ($user->isEtudiant()) {
                return redirect()->route('etudiant.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Ces identifiants ne correspondent pas à nos enregistrements.']);
    }

    public function setPassword(Request $request, $userId)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = \App\Models\User::findOrFail($userId);
        $user->password = Hash::make($request->password);
        $user->first_login = false;
        $user->save();

        Auth::login($user);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isProfesseur()) {
            return redirect()->route('professeur.dashboard');
        } elseif ($user->isEtudiant()) {
            return redirect()->route('etudiant.dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
