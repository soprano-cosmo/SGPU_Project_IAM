@extends('layouts.app')

@section('title', 'Tableau de bord Étudiant')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Tableau de bord</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('etudiant.notes') }}" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Voir mes notes</h3>
            </a>
            <a href="{{ route('etudiant.emploi-du-temps') }}" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Voir mon emploi du temps</h3>
            </a>
            <a href="{{ route('etudiant.presences') }}" class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Voir mes présences</h3>
            </a>
            <a href="{{ route('etudiant.course-materials.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Supports de cours</h3>
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-4">Annonces</h2>
            @if($annonces->isEmpty())
                <p class="text-gray-500">Aucune annonce pour le moment.</p>
            @else
                <div class="space-y-4">
                    @foreach($annonces as $annonce)
                        <div class="border-l-4 border-blue-500 pl-4">
                            <h3 class="font-semibold">{{ $annonce->titre }}</h3>
                            <p class="text-gray-600 text-sm">{{ $annonce->created_at->format('d/m/Y H:i') }}</p>
                            <p class="text-gray-700 mt-2">{{ $annonce->description }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
