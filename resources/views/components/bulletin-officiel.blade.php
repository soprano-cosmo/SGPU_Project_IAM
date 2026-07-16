{{-- Bulletin officiel imprimable — palette Study Space --}}
@php
    $etudiant = $bulletin->etudiant;
    $classe = $bulletin->classe ?? $etudiant?->classe;
    $annee = $bulletin->anneeScolaire;
    $matricule = str_pad((string) $etudiant->id, 6, '0', STR_PAD_LEFT);
    $prenom = $identite['prenom'] ?? '—';
    $nom = $identite['nom'] ?? '—';
@endphp

<div id="bulletin-document" class="bulletin-document bg-white">
    {{-- En-tête académique --}}
    <header class="bulletin-header border-b-4 border-primary pb-6 mb-6">
        <div class="flex items-start justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="h-20 w-20 rounded-full bg-accent flex items-center justify-center border-2 border-secondary shrink-0">
                    <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Logo Study Space" class="h-14 w-14 object-contain" />
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-secondary font-semibold">République — Enseignement Supérieur</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-primary leading-tight">Study Space</h1>
                    <p class="text-sm text-primary/70">Système de Gestion Pédagogique Universitaire (SGPU)</p>
                </div>
            </div>
            <div class="text-right text-sm text-primary/80 hidden sm:block">
                <p class="font-semibold text-primary">Bulletin de notes officiel</p>
                <p>Année universitaire : <strong>{{ $annee?->libelle ?? '—' }}</strong></p>
                <p>Document généré le {{ optional($bulletin->generer_le)->format('d/m/Y') ?? now()->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="bg-accent/60 border border-secondary/30 px-4 py-3 rounded">
                <p class="text-xs uppercase tracking-wide text-primary/60">Classe</p>
                <p class="font-bold text-primary">{{ $classe?->libelle ?? '—' }}</p>
                <p class="text-sm text-primary/70">{{ $classe?->filiere?->libelle ?? '' }}</p>
            </div>
            <div class="bg-accent/60 border border-secondary/30 px-4 py-3 rounded">
                <p class="text-xs uppercase tracking-wide text-primary/60">Niveau</p>
                <p class="font-bold text-primary">{{ $bulletin->niveau_licence }}</p>
            </div>
            <div class="bg-accent/60 border border-secondary/30 px-4 py-3 rounded">
                <p class="text-xs uppercase tracking-wide text-primary/60">Semestre</p>
                <p class="font-bold text-primary">Semestre {{ $bulletin->semestre }}</p>
            </div>
        </div>
    </header>

    {{-- Identification étudiant --}}
    <section class="mb-6 border-2 border-primary/20 rounded-lg overflow-hidden">
        <div class="bg-primary text-accent px-4 py-2 text-sm font-semibold uppercase tracking-wider">
            Identification de l'étudiant
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-0 divide-y sm:divide-y-0 sm:divide-x divide-primary/10">
            <div class="px-4 py-3">
                <p class="text-xs text-primary/60 uppercase">Nom</p>
                <p class="font-bold text-primary text-lg">{{ $nom }}</p>
            </div>
            <div class="px-4 py-3">
                <p class="text-xs text-primary/60 uppercase">Prénom</p>
                <p class="font-bold text-primary text-lg">{{ $prenom }}</p>
            </div>
            <div class="px-4 py-3">
                <p class="text-xs text-primary/60 uppercase">Matricule</p>
                <p class="font-bold text-primary text-lg font-mono">{{ $matricule }}</p>
            </div>
        </div>
    </section>

    {{-- Tableau des notes --}}
    <section class="mb-6">
        <div class="overflow-x-auto border border-primary/20 rounded-lg">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-primary text-accent">
                        <th class="text-left px-3 py-3 font-semibold">Matière</th>
                        <th class="text-center px-2 py-3 font-semibold w-20">Coef.</th>
                        <th class="text-center px-2 py-3 font-semibold w-28">Note de Classe</th>
                        <th class="text-center px-2 py-3 font-semibold w-28">Note d'Examen</th>
                        <th class="text-center px-2 py-3 font-semibold w-28">Note Finale</th>
                        <th class="text-left px-3 py-3 font-semibold">Appréciation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lignes as $ligne)
                        <tr class="border-t border-primary/10 {{ $loop->even ? 'bg-accent/30' : 'bg-white' }}">
                            <td class="px-3 py-2.5 font-medium text-primary">
                                {{ $ligne->matiere?->libelle ?? '—' }}
                                @if($ligne->matiere?->code)
                                    <span class="block text-xs text-primary/50">{{ $ligne->matiere->code }}</span>
                                @endif
                            </td>
                            <td class="text-center px-2 py-2.5 text-primary">{{ $ligne->matiere?->coefficient ?? '—' }}</td>
                            <td class="text-center px-2 py-2.5 text-primary font-semibold">
                                {{ $ligne->note_classe !== null ? number_format($ligne->note_classe, 2, ',', ' ') : '—' }}
                            </td>
                            <td class="text-center px-2 py-2.5 text-primary font-semibold">
                                {{ $ligne->note_examen !== null ? number_format($ligne->note_examen, 2, ',', ' ') : '—' }}
                            </td>
                            <td class="text-center px-2 py-2.5 font-bold {{ ($ligne->note_finale ?? 0) >= 10 ? 'text-green-700' : 'text-red-700' }}">
                                {{ $ligne->note_finale !== null ? number_format($ligne->note_finale, 2, ',', ' ') : '—' }}
                            </td>
                            <td class="px-3 py-2.5 text-primary/80">{{ $ligne->appreciation ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-primary/60">
                                Aucune matière de classe disponible pour ce bulletin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-secondary text-white border-t-2 border-primary">
                        <td colspan="4" class="px-3 py-3 text-right font-bold uppercase tracking-wide text-sm">
                            Moyenne générale semestrielle
                        </td>
                        <td class="text-center px-2 py-3 text-xl font-extrabold">
                            {{ $bulletin->moyenne_generale !== null ? number_format($bulletin->moyenne_generale, 2, ',', ' ') : '—' }}
                        </td>
                        <td class="px-3 py-3 text-sm">
                            {{ $bulletin->appreciation ?? '' }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <p class="mt-2 text-xs text-primary/50">
            Formules : Note de Classe = ((Moy. devoirs × 2) + Moy. interrogations) / 3 ·
            Note Finale = ((Note de Classe × 2) + Note d'Examen) / 3 ·
            Moyenne générale = Σ(Note Finale × Coefficient) / Σ(Coefficients)
        </p>
    </section>

    {{-- Appréciation globale & signature --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-8">
        <div class="border-2 border-dashed border-secondary/40 rounded-lg p-4 min-h-[120px]">
            <p class="text-xs uppercase tracking-wide text-secondary font-semibold mb-2">Appréciation globale de l'administration</p>
            <p class="text-primary leading-relaxed">{{ $bulletin->appreciation ?: '…………………………………………………………………………' }}</p>
        </div>
        <div class="border-2 border-primary/20 rounded-lg p-4 min-h-[120px] flex flex-col justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-primary/60 mb-1">Cachet et signature de l'administration</p>
                <p class="text-sm text-primary/70">Fait à ……………………, le {{ now()->format('d/m/Y') }}</p>
            </div>
            <div class="mt-6 flex justify-end">
                <div class="w-40 h-20 border border-dashed border-primary/30 rounded flex items-center justify-center text-xs text-primary/40">
                    Cachet / Signature
                </div>
            </div>
        </div>
    </section>

    <footer class="mt-8 pt-4 border-t border-primary/10 text-center text-xs text-primary/40">
        Study Space — Document officiel · Semestre {{ $bulletin->semestre }} · {{ $annee?->libelle }}
        @if($bulletin->est_publie)
            · Publié
        @endif
    </footer>
</div>

<style>
    @media print {
        @page {
            size: A4;
            margin: 12mm;
        }

        body * {
            visibility: hidden !important;
        }

        #bulletin-document,
        #bulletin-document * {
            visibility: visible !important;
        }

        #bulletin-document {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            box-shadow: none !important;
            border: none !important;
        }

        .no-print {
            display: none !important;
        }

        nav, footer.site-footer, .flash-messages {
            display: none !important;
        }
    }
</style>
