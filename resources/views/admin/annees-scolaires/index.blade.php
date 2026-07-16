@extends('layouts.app')

@section('title', 'Années scolaires')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Années scolaires</h1>
            <p class="mt-2 text-primary/70">
                Une seule année active à la fois. La transition déclenche passage, redoublement et diplomation.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.annees-scolaires.archives') }}"
               class="px-4 py-2 bg-accent hover:bg-accent-dark text-primary font-semibold rounded-lg transition text-sm">
                Consulter les archives
            </a>
            <a href="{{ route('admin.annees-scolaires.create') }}"
               class="px-4 py-2 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-lg transition text-sm">
                Nouvelle année
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif

    @if($anneeActive && $preflight)
        <div class="mb-6 border-l-4 {{ $preflight['ok'] ? 'border-green-500 bg-green-50' : 'border-amber-500 bg-amber-50' }} px-5 py-4 rounded-r-lg">
            <p class="font-bold text-primary">Année active : {{ $anneeActive->libelle }}</p>
            <p class="text-sm mt-1 {{ $preflight['ok'] ? 'text-green-800' : 'text-amber-900' }}">
                Préparation transition :
                {{ $preflight['prets'] }}/{{ $preflight['total'] }} étudiant(s) prêts —
                {{ $preflight['message'] }}
            </p>
            @unless($preflight['ok'])
                <a href="{{ route('admin.annees-scolaires.create') }}" class="inline-block mt-2 text-sm font-semibold text-secondary underline">
                    Voir le détail des bloqueurs →
                </a>
            @endunless
        </div>
    @endif

    @if(session('rapport_transition'))
        @php($r = session('rapport_transition'))
        <div class="mb-6 bg-white border border-secondary/30 rounded-xl p-5">
            <h2 class="font-bold text-primary mb-3">Rapport de transition</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="bg-accent/50 rounded-lg p-3">
                    <p class="text-2xl font-extrabold text-primary">{{ $r['promus'] ?? 0 }}</p>
                    <p class="text-xs text-primary/60">Promus</p>
                </div>
                <div class="bg-accent/50 rounded-lg p-3">
                    <p class="text-2xl font-extrabold text-primary">{{ $r['redoublants'] ?? 0 }}</p>
                    <p class="text-xs text-primary/60">Redoublants</p>
                </div>
                <div class="bg-accent/50 rounded-lg p-3">
                    <p class="text-2xl font-extrabold text-primary">{{ $r['diplomes'] ?? 0 }}</p>
                    <p class="text-xs text-primary/60">Diplômés</p>
                </div>
                <div class="bg-accent/50 rounded-lg p-3">
                    <p class="text-2xl font-extrabold text-primary">{{ $r['classes_creees'] ?? 0 }}</p>
                    <p class="text-xs text-primary/60">Classes créées</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white border border-primary/10 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-primary text-accent">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold">Libellé</th>
                    <th class="text-left px-4 py-3 font-semibold">Période</th>
                    <th class="text-center px-4 py-3 font-semibold">Statut</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-primary/10">
                @forelse($anneesScolaires as $annee)
                    <tr class="{{ $annee->actif ? 'bg-accent/40' : '' }}">
                        <td class="px-4 py-3 font-bold text-primary">{{ $annee->libelle }}</td>
                        <td class="px-4 py-3 text-primary/70">
                            {{ $annee->date_debut->format('d/m/Y') }} → {{ $annee->date_fin->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($annee->actif)
                                <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-primary/10 text-primary/60">Archivée</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.annees-scolaires.archives', ['annee_id' => $annee->id]) }}"
                               class="text-secondary hover:text-secondary-dark font-semibold text-xs">Archives</a>
                            <a href="{{ route('admin.annees-scolaires.edit', $annee) }}"
                               class="text-primary hover:text-primary-dark font-semibold text-xs">Modifier</a>
                            @unless($annee->actif)
                                <a href="{{ route('admin.annees-scolaires.preflight', $annee) }}"
                                   class="text-secondary hover:text-secondary-dark font-semibold text-xs">Activer</a>
                                <form action="{{ route('admin.annees-scolaires.destroy', $annee) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Supprimer cette année scolaire ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-xs">Supprimer</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-primary/50">Aucune année scolaire.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
