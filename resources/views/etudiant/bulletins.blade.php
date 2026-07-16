@extends('layouts.app')

@section('title', 'Mes bulletins')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Mes bulletins</h1>
        <p class="mt-2 text-primary/70">
            Consultez et imprimez vos bulletins officiels une fois publiés par l'administration.
        </p>
    </div>

    @if($bulletins->isEmpty())
        <div class="bg-white border border-primary/10 rounded-xl px-6 py-10 text-center">
            <p class="text-primary/60">Aucun bulletin publié pour le moment.</p>
            <p class="text-sm text-primary/40 mt-2">Les bulletins apparaissent ici après la clôture du semestre et leur publication.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($bulletins as $bulletin)
                <a href="{{ route('etudiant.bulletins.show', $bulletin) }}"
                   class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white border border-primary/10 hover:border-secondary rounded-xl px-5 py-4 transition">
                    <div>
                        <p class="font-bold text-primary text-lg">
                            {{ $bulletin->niveau_licence }} — Semestre {{ $bulletin->semestre }}
                        </p>
                        <p class="text-sm text-primary/60">
                            {{ $bulletin->classe?->libelle }}
                            · {{ $bulletin->anneeScolaire?->libelle }}
                            · Publié le {{ $bulletin->generer_le?->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs uppercase text-primary/50">Moyenne</p>
                            <p class="text-xl font-extrabold {{ ($bulletin->moyenne_generale ?? 0) >= 10 ? 'text-green-700' : 'text-red-700' }}">
                                {{ $bulletin->moyenne_generale !== null ? number_format($bulletin->moyenne_generale, 2, ',', ' ') : '—' }}
                            </p>
                        </div>
                        <span class="text-secondary font-bold">Voir →</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
