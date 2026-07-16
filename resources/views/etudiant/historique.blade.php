@extends('layouts.app')

@section('title', 'Historique académique')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Historique académique</h1>
        <p class="mt-2 text-primary/70">Consultez vos notes et bulletins des années scolaires précédentes.</p>
    </div>

    @if($annees->isEmpty())
        <div class="bg-white border border-primary/10 rounded-xl px-6 py-10 text-center text-primary/60">
            Aucun historique disponible pour le moment.
        </div>
    @else
        <form method="GET" action="{{ route('etudiant.historique') }}" class="mb-8 bg-white border border-primary/10 rounded-xl p-5">
            <label class="block text-sm font-semibold text-primary mb-2">Sélectionner une année</label>
            <div class="flex flex-col sm:flex-row gap-3">
                <select name="annee_id" class="flex-1 border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none"
                        onchange="this.form.submit()">
                    @foreach($annees as $a)
                        <option value="{{ $a->id }}" @selected($annee && $annee->id === $a->id)>
                            {{ $a->libelle }} {{ $a->actif ? '(année en cours)' : '' }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-accent font-semibold rounded-lg transition">
                    Afficher
                </button>
            </div>
        </form>

        @if($annee)
            @if($inscription)
                <div class="mb-6 bg-accent/50 border border-secondary/30 rounded-xl p-5">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                        <div>
                            <p class="text-xs text-primary/50 uppercase">Niveau</p>
                            <p class="font-bold text-primary">{{ $inscription->niveau_licence }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-primary/50 uppercase">Classe</p>
                            <p class="font-bold text-primary">{{ $inscription->classe?->libelle ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-primary/50 uppercase">Moyenne annuelle</p>
                            <p class="font-bold text-primary">
                                {{ $inscription->moyenne_annuelle !== null ? number_format($inscription->moyenne_annuelle, 2, ',', ' ') : '—' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-primary/50 uppercase">Décision</p>
                            <p class="font-bold text-primary">{{ $inscription->decision_label }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <h2 class="text-lg font-bold text-primary mb-3">Bulletins — {{ $annee->libelle }}</h2>
            @if($bulletins->isEmpty())
                <p class="text-primary/50 mb-8">Aucun bulletin publié pour cette année.</p>
            @else
                <div class="space-y-2 mb-8">
                    @foreach($bulletins as $bulletin)
                        <a href="{{ route('etudiant.bulletins.show', $bulletin) }}"
                           class="flex justify-between items-center bg-white border border-primary/10 hover:border-secondary rounded-xl px-4 py-3 transition">
                            <span class="font-semibold text-primary">
                                {{ $bulletin->niveau_licence }} — Semestre {{ $bulletin->semestre }}
                            </span>
                            <span class="font-bold {{ ($bulletin->moyenne_generale ?? 0) >= 10 ? 'text-green-700' : 'text-red-700' }}">
                                {{ $bulletin->moyenne_generale !== null ? number_format($bulletin->moyenne_generale, 2, ',', ' ') : '—' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            <h2 class="text-lg font-bold text-primary mb-3">Notes — {{ $annee->libelle }}</h2>
            <div class="bg-white border border-primary/10 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-primary text-accent">
                        <tr>
                            <th class="text-left px-3 py-2">Matière</th>
                            <th class="text-center px-3 py-2">Note</th>
                            <th class="text-center px-3 py-2">Type</th>
                            <th class="text-center px-3 py-2">Semestre</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary/10">
                        @forelse($notes as $note)
                            <tr>
                                <td class="px-3 py-2 text-primary font-medium">{{ $note->matiere?->libelle }}</td>
                                <td class="px-3 py-2 text-center font-bold {{ $note->valeur < 10 ? 'text-red-700' : 'text-green-700' }}">{{ $note->valeur }}</td>
                                <td class="px-3 py-2 text-center text-primary/70">{{ $note->type }}</td>
                                <td class="px-3 py-2 text-center">S{{ $note->semestre }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-3 py-6 text-center text-primary/50">Aucune note pour cette année.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</div>
@endsection
