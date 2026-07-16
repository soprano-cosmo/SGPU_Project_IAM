@extends('layouts.app')

@section('title', 'Nouveau mot de passe obligatoire')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white border border-primary/10 rounded-2xl p-8 shadow-sm">
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 rounded-full bg-accent flex items-center justify-center border-2 border-secondary mb-4">
                <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Study Space" class="h-10 w-10 object-contain">
            </div>
            <h1 class="text-2xl font-extrabold text-primary">Créer votre nouveau mot de passe</h1>
            <p class="mt-2 text-sm text-primary/70">
                Pour des raisons de sécurité, vous devez définir un mot de passe personnalisé
                avant d'accéder à Study Space.
            </p>
        </div>

        @if(session('warning'))
            <div class="mb-4 bg-amber-50 border border-amber-200 text-amber-900 px-3 py-2 rounded-lg text-sm">
                {{ session('warning') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.force.update') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-primary mb-2" for="password">Nouveau mot de passe</label>
                <input id="password" type="password" name="password" required minlength="8"
                       class="w-full border-2 border-secondary/30 rounded-xl px-4 py-3 text-primary focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                       placeholder="Minimum 8 caractères"
                       autocomplete="new-password">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-primary mb-2" for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                       class="w-full border-2 border-secondary/30 rounded-xl px-4 py-3 text-primary focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                       placeholder="Retapez le mot de passe"
                       autocomplete="new-password">
            </div>

            <button type="submit"
                    class="w-full bg-secondary hover:bg-secondary-dark text-white font-bold py-3 rounded-xl transition shadow-sm">
                Enregistrer et continuer
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-sm text-primary/50 hover:text-primary underline">
                Se déconnecter
            </button>
        </form>
    </div>
</div>
@endsection
