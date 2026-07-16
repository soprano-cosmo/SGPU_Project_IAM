@extends('layouts.app')

@section('title', 'Clôture de semestre')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Clôture de semestre</h1>
        <p class="mt-2 text-primary/70">
            La clôture calcule automatiquement les notes de classe, d'examen et finales pour tous les étudiants.
            Un semestre ne peut être clôturé <strong>qu'une seule fois</strong> par année scolaire.
        </p>
    </div>

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @isset($errorMessage)
        <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-lg">{{ $errorMessage }}</div>
    @endisset

    @if($anneeScolaire)
        <div class="mb-6 bg-accent border-l-4 border-secondary px-5 py-4 rounded-r-lg">
            <p class="text-sm text-primary/70">Année scolaire active</p>
            <p class="text-xl font-bold text-primary">{{ $anneeScolaire->libelle }}</p>
        </div>

        <div class="bg-white border border-primary/10 rounded-xl overflow-hidden shadow-sm">
            <div class="bg-primary text-accent px-5 py-3 font-semibold">
                Semestres — état de clôture
            </div>
            <div class="divide-y divide-primary/10">
                @foreach($statuts as $item)
                    @php($cloture = $item['cloture'])
                    <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-bold text-primary">Semestre {{ $item['semestre'] }}</span>
                                <span class="text-xs font-semibold uppercase tracking-wide px-2 py-1 rounded bg-accent text-primary">
                                    {{ $item['niveau_licence'] }}
                                </span>
                                @if($item['est_cloture'])
                                    <span class="text-xs font-semibold uppercase tracking-wide px-2 py-1 rounded bg-green-100 text-green-800">
                                        Clôturé
                                    </span>
                                @else
                                    <span class="text-xs font-semibold uppercase tracking-wide px-2 py-1 rounded bg-amber-100 text-amber-800">
                                        Ouvert
                                    </span>
                                @endif
                            </div>
                            @if($item['est_cloture'] && $cloture)
                                <p class="mt-1 text-sm text-primary/60">
                                    Clôturé le {{ $cloture->cloture_le?->format('d/m/Y à H:i') }}
                                    · {{ $cloture->lignes_calculees }} ligne(s) calculée(s)
                                </p>
                            @else
                                <p class="mt-1 text-sm text-primary/60">
                                    Calculera : Note de Classe, Note d'Examen, Note Finale pour chaque étudiant / matière.
                                </p>
                            @endif
                        </div>

                        <div class="shrink-0">
                            @if($item['est_cloture'])
                                <button type="button" disabled
                                        class="px-5 py-2.5 rounded-lg bg-primary/20 text-primary/50 font-semibold cursor-not-allowed">
                                    Déjà clôturé
                                </button>
                            @else
                                <form method="POST" action="{{ route('admin.cloture-semestre.store') }}"
                                      onsubmit="return confirm('Confirmer la clôture définitive du semestre {{ $item['semestre'] }} ? Cette action est irréversible.');">
                                    @csrf
                                    <input type="hidden" name="semestre" value="{{ $item['semestre'] }}">
                                    <button type="submit"
                                            class="px-5 py-2.5 rounded-lg bg-secondary hover:bg-secondary-dark text-white font-semibold transition">
                                        Clôturer le semestre {{ $item['semestre'] }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6 p-5 bg-white border border-secondary/30 rounded-xl">
            <h2 class="font-bold text-primary mb-2">Formules appliquées à la clôture</h2>
            <ul class="text-sm text-primary/80 space-y-1 list-disc list-inside">
                <li><strong>Note de Classe (CC)</strong> = ((Moyenne des devoirs × 2) + Moyenne des interrogations) / 3</li>
                <li><strong>Note d'Examen</strong> = note d'examen final de la matière</li>
                <li><strong>Note Finale</strong> = ((Note de Classe × 2) + Note d'Examen) / 3</li>
            </ul>
        </div>
    @endif
</div>
@endsection
