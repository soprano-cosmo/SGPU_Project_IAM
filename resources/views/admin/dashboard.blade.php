@extends('layouts.app')

@section('title', 'Tableau de bord Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($currentSchoolYear)
            <div class="mb-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow">
                <h2 class="text-2xl font-bold text-blue-800 mb-1">Année scolaire en cours : {{ $currentSchoolYear->libelle }}</h2>
                <p class="text-blue-700">
                    Du {{ \Carbon\Carbon::parse($currentSchoolYear->date_debut)->format('d/m/Y') }} 
                    au {{ \Carbon\Carbon::parse($currentSchoolYear->date_fin)->format('d/m/Y') }}
                </p>
            </div>
        @endif
        <h1 class="text-3xl font-bold mb-8">Tableau de bord</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Utilisateurs</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $users }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Classes</h3>
                <p class="text-3xl font-bold text-green-600">{{ $classes }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Filières</h3>
                <p class="text-3xl font-bold text-purple-600">{{ $filieres }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-4">Dernières annonces</h2>
            @if($annonces->isEmpty())
                <p class="text-gray-500">Aucune annonce pour le moment.</p>
            @else
                <div class="space-y-4">
                    @foreach($annonces as $annonce)
                        <div class="border-l-4 border-blue-500 pl-4">
                            <h3 class="font-semibold">{{ $annonce->titre }}</h3>
                            <p class="text-gray-600 text-sm">{{ $annonce->created_at->format('d/m/Y H:i') }}</p>
                            <p class="text-gray-700 mt-2">{{ Str::limit($annonce->description, 100) }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users') }}" class="bg-blue-500 hover:bg-blue-600 text-white p-4 rounded-lg text-center">Utilisateurs</a>
            <a href="{{ route('admin.filieres') }}" class="bg-green-500 hover:bg-green-600 text-white p-4 rounded-lg text-center">Filières</a>
            <a href="{{ route('admin.classes') }}" class="bg-purple-500 hover:bg-purple-600 text-white p-4 rounded-lg text-center">Classes</a>
            <a href="{{ route('admin.matieres') }}" class="bg-orange-500 hover:bg-orange-600 text-white p-4 rounded-lg text-center">Matières</a>
            <a href="{{ route('admin.annonces') }}" class="bg-red-500 hover:bg-red-600 text-white p-4 rounded-lg text-center">Annonces</a>
            <a href="{{ route('admin.emplois-du-temps') }}" class="bg-teal-500 hover:bg-teal-600 text-white p-4 rounded-lg text-center">Emplois du temps</a>
            <a href="{{ route('admin.affecter-matieres') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white p-4 rounded-lg text-center">Affecter matières</a>
            <a href="{{ route('admin.notes-etudiants') }}" class="bg-pink-500 hover:bg-pink-600 text-white p-4 rounded-lg text-center">Notes étudiants</a>
            <a href="{{ route('admin.annees-scolaires') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white p-4 rounded-lg text-center">Années scolaires</a>
        </div>
    </div>
@endsection
