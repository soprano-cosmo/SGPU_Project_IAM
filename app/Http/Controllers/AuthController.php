<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Votre compte a été désactivé par l\'administration. Veuillez contacter le support.']);
        }

        // Premier accès historique : compte sans mot de passe encore défini
        if ($user->first_login && empty($user->getRawOriginal('password'))) {
            return view('auth.first-login', ['user' => $user]);
        }

        if (!Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'] ?? '',
        ])) {
            return back()->withErrors(['email' => 'Ces identifiants ne correspondent pas à nos enregistrements.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if ($user->mustCustomizePassword()) {
            return redirect()->route('password.force.show');
        }

        return $this->redirectToDashboard($user);
    }

    /**
     * Formulaire obligatoire de nouveau mot de passe (utilisateur authentifié).
     */
    public function showForceChangePassword()
    {
        $user = Auth::user();

        if (!$user->mustCustomizePassword()) {
            return $this->redirectToDashboard($user);
        }

        return view('auth.force-change-password', compact('user'));
    }

    /**
     * Enregistre le nouveau mot de passe personnalisé.
     */
    public function updateForceChangePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation ne correspond pas.',
        ]);

        // Interdire de réutiliser le mot de passe temporaire
        if ($request->password === \App\Http\Controllers\Admin\RecuvaPasswordController::TEMP_PASSWORD) {
            return back()->withErrors([
                'password' => 'Veuillez choisir un mot de passe différent du mot de passe temporaire.',
            ]);
        }

        $user = Auth::user();

        if (!$user->mustCustomizePassword()) {
            return $this->redirectToDashboard($user);
        }

        $user->password = $request->password;
        $user->needs_password_customization = false;
        $user->first_login = false;
        $user->save();

        $request->session()->regenerate();

        return $this->redirectToDashboard($user)
            ->with('success', 'Votre nouveau mot de passe a été enregistré avec succès.');
    }

    /**
     * Première connexion historique (compte sans mot de passe).
     * Sécurisé : uniquement si first_login + password null.
     */
    public function setPassword(Request $request, $userId)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = \App\Models\User::findOrFail($userId);

        if (!$user->first_login || !empty($user->getRawOriginal('password'))) {
            abort(403, 'Cette opération n\'est plus disponible. Connectez-vous avec vos identifiants.');
        }

        if (!$user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte a été désactivé.',
            ]);
        }

        $user->password = $request->password;
        $user->first_login = false;
        $user->needs_password_customization = false;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectToDashboard($user)
            ->with('success', 'Votre mot de passe a été défini avec succès.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectToDashboard($user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isProfesseur()) {
            return redirect()->route('professeur.dashboard');
        }
        if ($user->isEtudiant()) {
            return redirect()->route('etudiant.dashboard');
        }

        return redirect()->route('login');
    }
}
