@extends('layouts.app')

@section('title', 'Nouvelle année scolaire')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-primary">Nouvelle année scolaire</h1>
        <p class="mt-2 text-primary/70">Format du libellé : <code class="bg-accent px-1 rounded">AAAA-AAAA</code> (ex. 2025-2026)</p>
    </div>

    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif

    @if($anneeActive)
        <div class="mb-6 border-l-4 {{ ($preflight['ok'] ?? false) ? 'border-green-500 bg-green-50' : 'border-amber-500 bg-amber-50' }} px-5 py-4 rounded-r-lg">
            <p class="font-bold text-primary">Année en cours : {{ $anneeActive->libelle }}</p>
            <p class="text-sm mt-1">{{ $preflight['message'] ?? '' }}</p>
            <p class="text-xs mt-2 text-primary/60">
                Pour activer immédiatement la nouvelle année, tous les étudiants doivent avoir leurs bulletins publiés
                pour les deux semestres de leur niveau (L1: S1+S2, L2: S3+S4, L3: S5+S6).
            </p>
        </div>
    @endif

    @if(session('manquants') && session('manquants')->isNotEmpty())
        <div class="mb-6 bg-white border border-red-200 rounded-xl overflow-hidden">
            <div class="bg-red-600 text-white px-4 py-2 font-semibold text-sm">Étudiants bloquant la transition</div>
            <div class="max-h-64 overflow-y-auto divide-y divide-red-100">
                @foreach(session('manquants') as $item)
                    <div class="px-4 py-3 text-sm">
                        <p class="font-semibold text-primary">{{ $item['etudiant']->name }}
                            <span class="text-primary/50">({{ $item['niveau'] }}{{ isset($item['classe']) ? ' — '.$item['classe'] : '' }})</span>
                        </p>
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

    <form method="POST" action="{{ route('admin.annees-scolaires.store') }}"
          class="bg-white border border-primary/10 rounded-xl p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-primary mb-2">Libellé</label>
            <input type="text" name="libelle" value="{{ old('libelle') }}" placeholder="2025-2026" required
                   class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
            @error('libelle') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-primary mb-2">Date de début</label>
                <input type="date" name="date_debut" value="{{ old('date_debut') }}" required
                       class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
                @error('date_debut') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-primary mb-2">Date de fin</label>
                <input type="date" name="date_fin" value="{{ old('date_fin') }}" required
                       class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
                @error('date_fin') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="border border-secondary/30 rounded-lg p-4 bg-accent/40">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="activer" value="1" class="mt-1"
                       {{ old('activer') ? 'checked' : '' }}
                       {{ ($preflight['ok'] ?? true) ? '' : '' }}>
                <span>
                    <span class="font-bold text-primary block">Activer immédiatement (lancer la transition)</span>
                    <span class="text-sm text-primary/70">
                        Désactive l'année précédente, calcule les moyennes annuelles, promeut / fait redoubler / diplômation,
                        crée les classes de la nouvelle année. Les professeurs devront être réaffectés manuellement.
                        Si la transition échoue, rien n'est modifié (transaction SQL).
                    </span>
                </span>
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-lg transition">
                Créer l'année
            </button>
            <a href="{{ route('admin.annees-scolaires') }}" class="px-5 py-2.5 bg-accent hover:bg-accent-dark text-primary font-semibold rounded-lg transition">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
