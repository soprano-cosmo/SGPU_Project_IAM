@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Mon Profil</h1>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-12 text-center">
                @if($user->profile_photo_url)
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="inline-flex w-24 h-24 rounded-full object-cover border-4 border-white mb-4">
                @else
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-white text-4xl font-bold text-blue-600 mb-4">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                <p class="text-blue-100">{{ $user->role->name }}</p>
            </div>
            
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nom complet</label>
                            <p class="text-lg font-medium text-gray-900">{{ $user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="text-lg font-medium text-gray-900">{{ $user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Rôle</label>
                            <p class="text-lg font-medium text-gray-900">{{ ucfirst($user->role->name) }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @if($user->isEtudiant() && $user->classe)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Classe</label>
                                <p class="text-lg font-medium text-gray-900">{{ $user->classe->libelle }}</p>
                            </div>
                            @if($user->classe->filiere)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Filière</label>
                                    <p class="text-lg font-medium text-gray-900">{{ $user->classe->filiere->libelle }}</p>
                                </div>
                            @endif
                        @endif

                        @if($user->isProfesseur() && $user->matiereAsProfesseur)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Matière assignée</label>
                                <p class="text-lg font-medium text-gray-900">{{ $user->matiereAsProfesseur->libelle }}</p>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Date d'inscription</label>
                            <p class="text-lg font-medium text-gray-900">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection