@extends('layouts.app')

@section('title', 'Tableau de bord Professeur')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Tableau de bord</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <a href="{{ route('professeur.notes') }}" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Gérer les notes</h3>
            </a>
            <a href="{{ route('professeur.presences') }}" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Gérer les présences</h3>
            </a>
            <a href="{{ route('professeur.course-materials.index') }}" class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-lg text-center">
                <h3 class="text-xl font-bold">Supports de cours</h3>
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold mb-6">Annonces de l'Administration</h2>
            
            @if($annonces->count() > 0)
                <div class="space-y-4">
                    @foreach($annonces as $annonce)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $annonce->titre }}</h3>
                            <p class="text-gray-600 mt-2">{{ $annonce->description }}</p>
                            <p class="text-sm text-gray-500 mt-2">Publié le {{ \Carbon\Carbon::parse($annonce->created_at)->translatedFormat('d/m/Y à H:i') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Aucune annonce pour le moment</p>
            @endif
        </div>
    </div>
@endsection
