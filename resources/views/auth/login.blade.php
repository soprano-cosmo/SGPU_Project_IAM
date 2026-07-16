@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img 
                src="{{ asset('images/graduation-bg.jpeg') }}" 
                alt="Background" 
                class="w-full h-full object-cover"
            />
            <!-- Overlay to improve readability -->
            <div class="absolute inset-0 bg-gradient-to-br from-primary/40 via-primary/50 to-primary/40"></div>
        </div>

        <!-- Login Card -->
        <div class="relative z-10 max-w-sm w-full mx-4 bg-accent/95 backdrop-blur-sm p-6 sm:p-10 rounded-2xl sm:rounded-3xl shadow-2xl border border-secondary/30">
            <div class="flex flex-col items-center mb-8">
                <div class="h-24 w-24 sm:h-32 sm:w-32 bg-primary rounded-full flex items-center justify-center shadow-2xl mb-4">
                    <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Study Space Logo" class="h-18 w-18 sm:h-24 sm:w-24 object-contain" />
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Study Space</h1>
                <p class="text-primary/70 text-xs sm:text-sm mt-1">Système de Gestion Universitaire</p>
            </div>
            
            <h2 class="text-lg sm:text-xl font-bold mb-8 text-center text-primary">Connexion à votre compte</h2>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-6">
                    <label class="block text-primary text-sm font-semibold mb-2" for="email">
                        Adresse e-mail
                    </label>
                    <input 
                        class="shadow-sm border-2 border-secondary/30 focus:border-secondary rounded-xl w-full py-3 px-4 text-primary leading-tight focus:outline-none focus:ring-2 focus:ring-secondary/20 transition-all bg-white" 
                        id="email" 
                        type="email" 
                        name="email" 
                        required
                        placeholder="ex: etudiant@universite.ml"
                    />
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-8">
                    <label class="block text-primary text-sm font-semibold mb-2" for="password">
                        Mot de passe
                    </label>
                    <input 
                        class="shadow-sm border-2 border-secondary/30 focus:border-secondary rounded-xl w-full py-3 px-4 text-primary leading-tight focus:outline-none focus:ring-2 focus:ring-secondary/20 transition-all bg-white" 
                        id="password" 
                        type="password" 
                        name="password"
                        placeholder="••••••••"
                    />
                </div>
                
                <div class="flex items-center justify-center">
                    <button 
                        class="w-full bg-gradient-to-r from-secondary to-secondary-dark hover:from-secondary-dark hover:to-secondary text-white font-bold py-3 px-6 sm:px-10 rounded-xl focus:outline-none focus:ring-4 focus:ring-secondary/30 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5" 
                        type="submit"
                    >
                        Se Connecter
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
