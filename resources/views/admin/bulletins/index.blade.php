@extends('layouts.app')

@section('title', 'Bulletins')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Bulletins officiels</h1>
            <p class="mt-2 text-primary/70">
                Génération et publication des bulletins par classe et semestre.
                Un semestre doit être <strong>clôturé</strong> avant toute génération.
            </p>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    @if(!$anneeScolaire)
        <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-lg">
            Aucune année scolaire active. Définissez-en une avant de gérer les bulletins.
        </div>
    @else
        <div class="mb-6 bg-accent border-l-4 border-secondary px-5 py-4 rounded-r-lg">
            <p class="text-sm text-primary/70">Année scolaire active</p>
            <p class="text-xl font-bold text-primary">{{ $anneeScolaire->libelle }}</p>
        </div>

        {{-- Filtres --}}
        <form method="GET" action="{{ route('admin.bulletins.index') }}"
              class="mb-8 bg-white border border-primary/10 rounded-xl p-5 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-sm font-semibold text-primary mb-2">Classe</label>
                <select name="classe_id" class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none"
                        onchange="this.form.submit()">
                    <option value="">— Sélectionner —</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected($classe && $classe->id === $c->id)>
                            {{ $c->libelle }} ({{ $c->niveau_licence }} — {{ $c->filiere?->libelle }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-primary mb-2">Semestre</label>
                <select name="semestre" class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none"
                        @disabled(!$classe) onchange="this.form.submit()">
                    <option value="">— Sélectionner —</option>
                    @foreach($availableSemestres as $s)
                        <option value="{{ $s }}" @selected((int)$semestre === (int)$s)>
                            Semestre {{ $s }}
                            {{ in_array($s, $clotures, true) ? '✓ clôturé' : '(ouvert)' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full px-4 py-2.5 bg-primary hover:bg-primary-dark text-accent font-semibold rounded-lg transition">
                    Afficher
                </button>
            </div>
        </form>

        @if($classe && $semestre)
            <div class="bg-white border border-primary/10 rounded-xl overflow-hidden mb-8">
                <div class="bg-primary text-accent px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold">{{ $classe->libelle }} — Semestre {{ $semestre }}</h2>
                        <p class="text-sm text-accent/80">{{ $classe->filiere?->libelle }} · {{ $classe->niveau_licence }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($isSemestreCloture)
                            <span class="text-xs font-semibold uppercase px-2 py-1 rounded bg-green-500/20 text-green-100 border border-green-400/40">
                                Semestre clôturé
                            </span>
                            <form method="POST" action="{{ route('admin.bulletins.generer') }}"
                                  onsubmit="return confirm('Générer et publier les bulletins de cette classe pour le semestre {{ $semestre }} ?');">
                                @csrf
                                <input type="hidden" name="classe_id" value="{{ $classe->id }}">
                                <input type="hidden" name="semestre" value="{{ $semestre }}">
                                <button type="submit"
                                        class="px-4 py-2 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-lg transition text-sm">
                                    Générer et Publier
                                </button>
                            </form>
                        @else
                            <span class="text-xs font-semibold uppercase px-2 py-1 rounded bg-amber-500/20 text-amber-100 border border-amber-400/40">
                                Semestre non clôturé — génération bloquée
                            </span>
                        @endif
                    </div>
                </div>

                @if(!$isSemestreCloture)
                    <div class="px-5 py-4 bg-amber-50 text-amber-900 text-sm border-b border-amber-100">
                        Clôturez d'abord le semestre {{ $semestre }} depuis
                        <a href="{{ route('admin.cloture-semestre.index') }}" class="font-semibold underline">l'interface de clôture</a>
                        avant de pouvoir générer les bulletins.
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-accent text-primary">
                            <tr>
                                <th class="text-left px-4 py-3 font-semibold">Étudiant</th>
                                <th class="text-center px-4 py-3 font-semibold">Matricule</th>
                                <th class="text-center px-4 py-3 font-semibold">Moyenne</th>
                                <th class="text-center px-4 py-3 font-semibold">Statut</th>
                                <th class="text-center px-4 py-3 font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-primary/10">
                            @forelse($etudiants as $etudiant)
                                @php($bulletin = $etudiant->bulletins->first())
                                <tr class="hover:bg-accent/40">
                                    <td class="px-4 py-3 font-medium text-primary">{{ $etudiant->name }}</td>
                                    <td class="px-4 py-3 text-center font-mono text-primary/80">
                                        {{ str_pad($etudiant->id, 6, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold {{ ($bulletin?->moyenne_generale ?? 0) >= 10 ? 'text-green-700' : 'text-primary' }}">
                                        {{ $bulletin?->moyenne_generale !== null ? number_format($bulletin->moyenne_generale, 2, ',', ' ') : '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($bulletin?->est_publie)
                                            <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-green-100 text-green-800">Publié</span>
                                        @elseif($bulletin)
                                            <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-primary/10 text-primary">Brouillon</span>
                                        @else
                                            <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-primary/5 text-primary/50">Non généré</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($bulletin)
                                            <a href="{{ route('admin.bulletins.show', $bulletin) }}"
                                               class="inline-flex px-3 py-1.5 bg-secondary hover:bg-secondary-dark text-white text-xs font-semibold rounded-lg transition">
                                                Voir le bulletin
                                            </a>
                                        @else
                                            <span class="text-primary/40 text-xs">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-primary/50">Aucun étudiant dans cette classe.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($etudiants->isNotEmpty())
                    <div class="px-5 py-3 bg-accent/50 text-sm text-primary/70 border-t border-primary/10">
                        {{ $bulletinsPublies }} / {{ $etudiants->count() }} bulletin(s) publié(s)
                    </div>
                @endif
            </div>
        @else
            {{-- Vue d'ensemble par classes / semestres --}}
            <h2 class="text-lg font-bold text-primary mb-4">Vue d'ensemble par classe</h2>
            <div class="space-y-4">
                @foreach($overview as $row)
                    <div class="bg-white border border-primary/10 rounded-xl p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                            <div>
                                <h3 class="font-bold text-primary text-lg">{{ $row['classe']->libelle }}</h3>
                                <p class="text-sm text-primary/60">
                                    {{ $row['classe']->filiere?->libelle }} · {{ $row['classe']->niveau_licence }}
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($row['semestres'] as $s)
                                <a href="{{ route('admin.bulletins.index', ['classe_id' => $row['classe']->id, 'semestre' => $s['semestre']]) }}"
                                   class="flex items-center justify-between px-4 py-3 rounded-lg border transition
                                          {{ $s['cloture'] ? 'border-secondary/40 bg-accent/40 hover:bg-accent' : 'border-primary/10 bg-primary/5 hover:bg-primary/10' }}">
                                    <div>
                                        <p class="font-semibold text-primary">Semestre {{ $s['semestre'] }}</p>
                                        <p class="text-xs text-primary/60">
                                            {{ $s['cloture'] ? 'Clôturé' : 'Non clôturé' }}
                                            · {{ $s['bulletins_publies'] }} bulletin(s)
                                        </p>
                                    </div>
                                    <span class="text-secondary font-bold">→</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>
@endsection
