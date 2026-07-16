@extends('layouts.app')

@section('title', 'Première connexion')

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
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 via-indigo-900/50 to-purple-900/40"></div>
        </div>

        <!-- First Login Card -->
        <div class="relative z-10 max-w-md w-full mx-4 bg-white/95 backdrop-blur-sm p-10 rounded-3xl shadow-2xl border border-white/30">
            <div class="flex flex-col items-center mb-8">
                <div class="h-28 w-28 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-full flex items-center justify-center shadow-2xl mb-4">
                    <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Study Space Logo" class="h-20 w-20 object-contain" />
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900">Study Space</h1>
                <p class="text-gray-600 text-sm mt-1">Système de Gestion Universitaire</p>
            </div>
            
            <h2 class="text-xl font-bold mb-8 text-center text-gray-800">Définir votre mot de passe</h2>
            
            <form method="POST" action="{{ route('password.set', $user->id) }}">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-800 text-sm font-semibold mb-2" for="password">
                        Nouveau mot de passe
                    </label>
                    <input 
                        class="shadow-sm border-2 border-gray-200 focus:border-blue-500 rounded-xl w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-200 transition-all" 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        minlength="8"
                        placeholder="••••••••"
                    >
                </div>
                
                <div class="mb-8">
                    <label class="block text-gray-800 text-sm font-semibold mb-2" for="password_confirmation">
                        Confirmer le mot de passe
                    </label>
                    <input 
                        class="shadow-sm border-2 border-gray-200 focus:border-blue-500 rounded-xl w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-200 transition-all" 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        minlength="8"
                        placeholder="••••••••"
                    >
                </div>
                
                <div class="flex items-center justify-center">
                    <button 
                        class="bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold py-3 px-10 rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5" 
                        type="submit"
                    >
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
