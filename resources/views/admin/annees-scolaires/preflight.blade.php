@extends('layouts.app')

@section('title', 'Activation — ' . $anneeScolaire->libelle)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Activer {{ $anneeScolaire->libelle }}</h1>
        <p class="mt-2 text-primary/70">
            Cette action désactivera {{ $anneeActive?->libelle ?? 'l\'année courante' }} et exécutera l'algorithme de passage / redoublement.
        </p>
    </div>

    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif

    <div class="mb-6 bg-white border border-primary/10 rounded-xl p-5">
        <h2 class="font-bold text-primary mb-2">Contrôle de préconditions</h2>
        <p class="text-sm {{ $preflight['ok'] ? 'text-green-700' : 'text-amber-800' }}">
            {{ $preflight['message'] }}
            ({{ $preflight['prets'] }}/{{ $preflight['total'] }} prêts)
        </p>
    </div>

    @php($manquants = session('manquants') ?? $preflight['manquants'])
    @if($manquants->isNotEmpty())
        <div class="mb-6 bg-white border border-red-200 rounded-xl overflow-hidden">
            <div class="bg-red-600 text-white px-4 py-2 font-semibold text-sm">
                Rapport d'erreur — {{ $manquants->count() }} étudiant(s) concerné(s)
            </div>
            <div class="max-h-80 overflow-y-auto divide-y divide-red-100">
                @foreach($manquants as $item)
                    <div class="px-4 py-3 text-sm">
                        <p class="font-semibold text-primary">
                            {{ $item['etudiant']->name }}
                            <span class="text-primary/50 font-mono text-xs ml-2">
                                {{ str_pad($item['etudiant']->id, 6, '0', STR_PAD_LEFT) }}
                            </span>
                        </p>
                        <p class="text-xs text-primary/50">{{ $item['niveau'] }}{{ isset($item['classe']) ? ' — '.$item['classe'] : '' }}</p>
                        <ul class="mt-1 text-red-700 list-disc list-inside">
                            @foreach($item['raisons'] as $raison)
                                <li>{{ $raison }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($preflight['ok'])
        <form method="POST" action="{{ route('admin.annees-scolaires.activer', $anneeScolaire) }}"
              onsubmit="return confirm('Confirmer l\'activation de {{ $anneeScolaire->libelle }} et la transition complète ? Cette opération est critique.');"
              class="bg-accent/50 border border-secondary/30 rounded-xl p-5">
            @csrf
            <p class="text-sm text-primary/80 mb-4">
                À l'activation : Moyenne Annuelle = (S impair + S pair) / 2 · ≥ 10 → passage (L3 → diplômé) · &lt; 10 → redoublement.
                Les professeurs seront désaffectés des matières (réaffectation manuelle requise).
            </p>
            <button type="submit" class="px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-lg transition">
                Confirmer l'activation et la transition
            </button>
        </form>
    @else
        <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-lg text-sm">
            Transition bloquée. Clôturez les semestres manquants et publiez les bulletins avant de réessayer.
            <a href="{{ route('admin.cloture-semestre.index') }}" class="font-semibold underline ml-1">Clôture</a> ·
            <a href="{{ route('admin.bulletins.index') }}" class="font-semibold underline">Bulletins</a>
        </div>
    @endif
</div>
@endsection
