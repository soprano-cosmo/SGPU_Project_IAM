@extends('layouts.app')

@section('title', 'Modifier un utilisateur')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Modifier un utilisateur</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if($user->profile_photo_url)
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Photo actuelle</label>
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-gray-200">
                    </div>
                @endif
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nom</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" type="text" name="name" value="{{ $user->name }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" type="email" name="email" value="{{ $user->email }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="role_id">Rôle</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="role_id" name="role_id" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="classe_id">Classe (optionnel pour étudiants)</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="classe_id" name="classe_id">
                        <option value="">Aucune</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ $user->classe_id == $classe->id ? 'selected' : '' }}>{{ $classe->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="niveau_licence">Niveau Licence</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="niveau_licence" name="niveau_licence" required>
                        <option value="">Sélectionner un niveau</option>
                        <option value="L1" {{ (old('niveau_licence') ?? $user->niveau_licence) == 'L1' ? 'selected' : '' }}>L1</option>
                        <option value="L2" {{ (old('niveau_licence') ?? $user->niveau_licence) == 'L2' ? 'selected' : '' }}>L2</option>
                        <option value="L3" {{ (old('niveau_licence') ?? $user->niveau_licence) == 'L3' ? 'selected' : '' }}>L3</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="profile_photo">Modifier la photo de profil</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="profile_photo" type="file" name="profile_photo">
                    <p class="text-xs text-gray-500 mt-1">Formats acceptés : jpeg, png, jpg, gif | Taille maximale : 2 Mo</p>
                </div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.users') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">Annuler</a>
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection
