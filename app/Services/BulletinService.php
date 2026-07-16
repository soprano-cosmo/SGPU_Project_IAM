<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\SemestreBulletin;
use App\Models\SemestreCloture;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BulletinService
{
    public function __construct(private NoteCalculService $calcul) {}

    public function assertSemestreCloture(AnneeScolaire $annee, int $semestre): void
    {
        if (!SemestreCloture::estCloture($annee->id, $semestre)) {
            throw new RuntimeException(
                "Le semestre {$semestre} n'est pas encore clôturé. La génération des bulletins est impossible tant que la clôture n'a pas été effectuée."
            );
        }
    }

    /**
     * Génère et publie les bulletins de tous les étudiants d'une classe pour un semestre.
     *
     * @return Collection<int, Bulletin>
     */
    public function genererEtPublierClasse(Classe $classe, int $semestre, User $admin): Collection
    {
        $annee = AnneeScolaire::where('actif', true)->first()
            ?? throw new RuntimeException("Aucune année scolaire active.");

        $this->assertSemestreCloture($annee, $semestre);

        $niveau = $classe->niveau_licence;
        $semestresValides = SemestreCloture::semestresPourNiveau($niveau);

        if (!in_array((int) $semestre, $semestresValides, true)) {
            throw new RuntimeException("Le semestre {$semestre} n'est pas valide pour le niveau {$niveau}.");
        }

        $matieres = $this->matieresDeClasse($classe);

        return DB::transaction(function () use ($classe, $semestre, $admin, $annee, $niveau, $matieres) {
            $etudiants = User::query()
                ->whereHas('role', fn ($q) => $q->where('name', 'etudiant'))
                ->where('classe_id', $classe->id)
                ->orderBy('name')
                ->get();

            $bulletins = collect();

            foreach ($etudiants as $etudiant) {
                $bulletins->push(
                    $this->genererPourEtudiant($etudiant, $classe, $annee, $niveau, $semestre, $matieres, $admin, true)
                );
            }

            return $bulletins;
        });
    }

    public function genererPourEtudiant(
        User $etudiant,
        Classe $classe,
        AnneeScolaire $annee,
        string $niveau,
        int $semestre,
        Collection $matieres,
        User $admin,
        bool $publier = true
    ): Bulletin {
        $lignes = SemestreBulletin::query()
            ->where('etudiant_id', $etudiant->id)
            ->where('annee_scolaire_id', $annee->id)
            ->where('niveau_licence', $niveau)
            ->where('semestre', $semestre)
            ->whereIn('matiere_id', $matieres->pluck('id'))
            ->with('matiere')
            ->get();

        $pourMoyenne = $lignes->map(fn (SemestreBulletin $ligne) => (object) [
            'note_finale' => $ligne->note_finale,
            'coefficient' => $ligne->matiere?->coefficient ?? 0,
        ]);

        $moyenne = $this->calcul->calculerMoyenneGenerale($pourMoyenne);

        return Bulletin::updateOrCreate(
            [
                'etudiant_id' => $etudiant->id,
                'annee_scolaire_id' => $annee->id,
                'niveau_licence' => $niveau,
                'semestre' => $semestre,
            ],
            [
                'classe_id' => $classe->id,
                'moyenne_generale' => $moyenne,
                'appreciation' => SemestreBulletin::appreciationPourNote($moyenne),
                'est_publie' => $publier,
                'generer_par' => $admin->id,
                'generer_le' => now(),
            ]
        );
    }

    public function matieresDeClasse(Classe $classe): Collection
    {
        return Matiere::query()
            ->where('filiere_id', $classe->filiere_id)
            ->where('niveau_licence', $classe->niveau_licence)
            ->orderBy('libelle')
            ->get();
    }

    /**
     * Lignes de bulletin limitées aux matières de la classe de l'étudiant.
     */
    public function lignesPourBulletin(Bulletin $bulletin): Collection
    {
        $classe = $bulletin->classe ?? $bulletin->etudiant?->classe;

        if (!$classe) {
            return collect();
        }

        $matiereIds = $this->matieresDeClasse($classe)->pluck('id');

        return SemestreBulletin::query()
            ->where('etudiant_id', $bulletin->etudiant_id)
            ->where('niveau_licence', $bulletin->niveau_licence)
            ->where('semestre', $bulletin->semestre)
            ->when($bulletin->annee_scolaire_id, fn ($q) => $q->where('annee_scolaire_id', $bulletin->annee_scolaire_id))
            ->whereIn('matiere_id', $matiereIds)
            ->with('matiere')
            ->get()
            ->sortBy(fn (SemestreBulletin $l) => $l->matiere?->libelle ?? '')
            ->values();
    }

    public function parseNomPrenom(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) <= 1) {
            return [
                'prenom' => $parts[0] ?? '—',
                'nom' => '—',
            ];
        }

        return [
            'prenom' => array_shift($parts),
            'nom' => implode(' ', $parts),
        ];
    }
}
