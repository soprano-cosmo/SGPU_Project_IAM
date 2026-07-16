@extends('layouts.app')

@section('title', 'Tableau de bord Professeur')

@section('content')
    <h1 class="text-2xl sm:text-3xl font-extrabold text-primary mb-2">Tableau de bord</h1>
    <p class="text-primary/60 text-sm mb-8">Utilisez le menu ☰ en haut à gauche pour accéder à vos outils pédagogiques.</p>

    <div class="bg-white rounded-xl border border-primary/10 p-6">
        <h2 class="text-xl font-bold text-primary mb-6">Annonces de l'administration</h2>

        @if($annonces->count() > 0)
            <div class="space-y-4">
                @foreach($annonces as $annonce)
                    <div class="border border-primary/10 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-primary">{{ $annonce->titre }}</h3>
                        <p class="text-primary/80 mt-2">{{ $annonce->description }}</p>
                        <p class="text-sm text-primary/50 mt-2">
                            Publié le {{ \Carbon\Carbon::parse($annonce->created_at)->translatedFormat('d/m/Y à H:i') }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-primary/50 text-center py-8">Aucune annonce pour le moment</p>
        @endif
    </div>
@endsection
