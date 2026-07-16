@extends('layouts.app')

@section('title', 'Archives académiques')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Archives académiques</h1>
        <p class="mt-2 text-primary/70">Consultez les inscriptions, décisions et bulletins d'une année donnée.</p>
    </div>

    <form method="GET" action="{{ route('admin.annees-scolaires.archives') }}" class="mb-8 bg-white border border-primary/10 rounded-xl p-5 flex flex-col sm:flex-row gap-4 items-end">
        <div class="flex-1 w-full">
            <label class="block text-sm font-semibold text-primary mb-2">Année scolaire</label>
            <select name="annee_id" class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none"
                    onchange="this.form.submit()">
                @foreach($annees as $a)
                    <option value="{{ $a->id }}" @selected($annee && $annee->id === $a->id)>
                        {{ $a->libelle }} {{ $a->actif ? '(active)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-accent font-semibold rounded-lg transition">
            Afficher
        </button>
    </form>

    @if($annee && $stats)
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-8">
            <div class="bg-white border border-primary/10 rounded-xl p-4 text-center">
                <p class="text-2xl font-extrabold text-primary">{{ $stats['etudiants'] }}</p>
                <p class="text-xs text-primary/60">Inscriptions</p>
            </div>
            <div class="bg-white border border-primary/10 rounded-xl p-4 text-center">
                <p class="text-2xl font-extrabold text-primary">{{ $stats['bulletins'] }}</p>
                <p class="text-xs text-primary/60">Bulletins</p>
            </div>
            <div class="bg-white border border-primary/10 rounded-xl p-4 text-center">
                <p class="text-2xl font-extrabold text-primary">{{ $stats['notes'] }}</p>
                <p class="text-xs text-primary/60">Notes</p>
            </div>
            <div class="bg-white border border-primary/10 rounded-xl p-4 text-center">
                <p class="text-2xl font-extrabold text-primary">{{ $stats['classes'] }}</p>
                <p class="text-xs text-primary/60">Classes</p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 mb-8">
            <div class="bg-accent/50 rounded-xl p-3 text-center">
                <p class="text-xl font-bold text-primary">{{ $stats['promus'] }}</p>
                <p class="text-xs text-primary/60">Décisions passage</p>
            </div>
            <div class="bg-accent/50 rounded-xl p-3 text-center">
                <p class="text-xl font-bold text-primary">{{ $stats['redoublants'] }}</p>
                <p class="text-xs text-primary/60">Redoublements</p>
            </div>
            <div class="bg-accent/50 rounded-xl p-3 text-center">
                <p class="text-xl font-bold text-primary">{{ $stats['diplomes'] }}</p>
                <p class="text-xs text-primary/60">Diplômés</p>
            </div>
        </div>

        <h2 class="text-lg font-bold text-primary mb-4">Étudiants inscrits — {{ $annee->libelle }}</h2>
        @forelse($inscriptions as $niveau => $groupe)
            <div class="mb-6 bg-white border border-primary/10 rounded-xl overflow-hidden">
                <div class="bg-primary text-accent px-4 py-2 font-semibold">{{ $niveau }}</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-accent text-primary">
                            <tr>
                                <th class="text-left px-3 py-2">Étudiant</th>
                                <th class="text-left px-3 py-2">Classe</th>
                                <th class="text-center px-3 py-2">Moy. S1*</th>
                                <th class="text-center px-3 py-2">Moy. S2*</th>
                                <th class="text-center px-3 py-2">Annuelle</th>
                                <th class="text-center px-3 py-2">Décision</th>
                                <th class="text-center px-3 py-2">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-primary/10">
                            @foreach($groupe as $ins)
                                <tr>
                                    <td class="px-3 py-2 font-medium text-primary">{{ $ins->etudiant?->name }}</td>
                                    <td class="px-3 py-2 text-primary/70">{{ $ins->classe?->libelle ?? '—' }}</td>
                                    <td class="px-3 py-2 text-center">{{ $ins->moyenne_semestre_1 !== null ? number_format($ins->moyenne_semestre_1, 2, ',', ' ') : '—' }}</td>
                                    <td class="px-3 py-2 text-center">{{ $ins->moyenne_semestre_2 !== null ? number_format($ins->moyenne_semestre_2, 2, ',', ' ') : '—' }}</td>
                                    <td class="px-3 py-2 text-center font-bold">{{ $ins->moyenne_annuelle !== null ? number_format($ins->moyenne_annuelle, 2, ',', ' ') : '—' }}</td>
                                    <td class="px-3 py-2 text-center text-xs">{{ $ins->decision_label }}</td>
                                    <td class="px-3 py-2 text-center text-xs">{{ $ins->statut }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="px-3 py-2 text-xs text-primary/40">* Semestres impair / pair du niveau (ex. L1 : S1/S2)</p>
            </div>
        @empty
            <p class="text-primary/50 mb-8">Aucune inscription pour cette année.</p>
        @endforelse

        <h2 class="text-lg font-bold text-primary mb-4">Bulletins publiés</h2>
        <div class="bg-white border border-primary/10 rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-primary text-accent">
                    <tr>
                        <th class="text-left px-3 py-2">Étudiant</th>
                        <th class="text-center px-3 py-2">Niveau</th>
                        <th class="text-center px-3 py-2">Semestre</th>
                        <th class="text-center px-3 py-2">Moyenne</th>
                        <th class="text-center px-3 py-2">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/10">
                    @forelse($bulletins as $bulletin)
                        <tr>
                            <td class="px-3 py-2 text-primary font-medium">{{ $bulletin->etudiant?->name }}</td>
                            <td class="px-3 py-2 text-center">{{ $bulletin->niveau_licence }}</td>
                            <td class="px-3 py-2 text-center">S{{ $bulletin->semestre }}</td>
                            <td class="px-3 py-2 text-center font-bold">{{ $bulletin->moyenne_generale !== null ? number_format($bulletin->moyenne_generale, 2, ',', ' ') : '—' }}</td>
                            <td class="px-3 py-2 text-center">
                                <a href="{{ route('admin.bulletins.show', $bulletin) }}" class="text-secondary font-semibold text-xs">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-6 text-center text-primary/50">Aucun bulletin publié.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
