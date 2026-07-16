@extends('layouts.app')

@section('title', 'Tableau de bord Admin')

@section('content')
    @if($currentSchoolYear)
        <div class="mb-8 bg-white border-l-4 border-secondary p-6 rounded-xl border border-primary/10">
            <h2 class="text-xl sm:text-2xl font-bold text-primary mb-1">Année scolaire en cours : {{ $currentSchoolYear->libelle }}</h2>
            <p class="text-primary/80 text-sm sm:text-base">
                Du {{ \Carbon\Carbon::parse($currentSchoolYear->date_debut)->format('d/m/Y') }}
                au {{ \Carbon\Carbon::parse($currentSchoolYear->date_fin)->format('d/m/Y') }}
            </p>
            <p class="mt-3 text-sm text-primary/60">Utilisez le menu ☰ en haut à gauche pour accéder à toutes les fonctionnalités.</p>
        </div>
    @endif

    <h1 class="text-2xl sm:text-3xl font-extrabold mb-8 text-primary">Tableau de bord</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-primary/10">
            <h3 class="text-lg font-semibold text-primary/80 mb-2">Utilisateurs</h3>
            <p class="text-3xl font-bold text-primary">{{ $users }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-primary/10">
            <h3 class="text-lg font-semibold text-primary/80 mb-2">Classes</h3>
            <p class="text-3xl font-bold text-primary">{{ $classes }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-primary/10">
            <h3 class="text-lg font-semibold text-primary/80 mb-2">Filières</h3>
            <p class="text-3xl font-bold text-primary">{{ $filieres }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-primary/10">
        <h2 class="text-xl sm:text-2xl font-bold mb-4 text-primary">Dernières annonces</h2>
        @if($annonces->isEmpty())
            <p class="text-primary/60">Aucune annonce pour le moment.</p>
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
