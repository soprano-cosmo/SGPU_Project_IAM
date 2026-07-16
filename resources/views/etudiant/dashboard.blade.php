@extends('layouts.app')

@section('title', 'Tableau de bord Étudiant')

@section('content')
    <h1 class="text-2xl sm:text-3xl font-extrabold text-primary mb-2">Tableau de bord</h1>
    <p class="text-primary/60 text-sm mb-8">Utilisez le menu ☰ en haut à gauche pour naviguer dans votre espace.</p>

    <div class="bg-white p-6 rounded-xl border border-primary/10">
        <h2 class="text-xl font-bold text-primary mb-4">Annonces</h2>
        @if($annonces->isEmpty())
            <p class="text-primary/50">Aucune annonce pour le moment.</p>
        @else
            <div class="space-y-4">
                @foreach($annonces as $annonce)
                    <div class="border-l-4 border-secondary pl-4">
                        <h3 class="font-semibold text-primary">{{ $annonce->titre }}</h3>
                        <p class="text-primary/60 text-sm">{{ $annonce->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-primary/80 mt-2">{{ $annonce->description }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
