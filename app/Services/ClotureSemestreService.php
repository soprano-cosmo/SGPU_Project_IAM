<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\SemestreBulletin;
use App\Models\SemestreCloture;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class ClotureSemestreService
{
    public function __construct(private NoteCalculService $calcul) {}

    public function anneeActive(): AnneeScolaire
    {
        $annee = AnneeScolaire::where('actif', true)->first();

        if (!$annee) {
            throw new RuntimeException("Aucune année scolaire active n'est définie.");
        }

        return $annee;
    }

    public function statutClotures(AnneeScolaire $annee): array
    {
        $clotures = SemestreCloture::where('annee_scolaire_id', $annee->id)
            ->get()
            ->keyBy('semestre');

        $statuts = [];
        foreach ([1, 2, 3, 4, 5, 6] as $semestre) {
            $niveau = SemestreCloture::niveauPourSemestre($semestre);
            $statuts[$semestre] = [
                'semestre' => $semestre,
                'niveau_licence' => $niveau,
                'est_cloture' => $clotures->has($semestre),
                'cloture' => $clotures->get($semestre),
            ];
        }

        return $statuts;
    }

    public function cloturer(int $semestre, User $admin): SemestreCloture
    {
        if (!in_array($semestre, [1, 2, 3, 4, 5, 6], true)) {
            throw new InvalidArgumentException('Semestre invalide.');
        }

        $annee = $this->anneeActive();
        $niveau = SemestreCloture::niveauPourSemestre($semestre);

        if (SemestreCloture::estCloture($annee->id, $semestre)) {
            throw new RuntimeException(
                "Le semestre {$semestre} est déjà clôturé pour l'année {$annee->libelle}. Une clôture ne peut être effectuée qu'une seule fois."
            );
        }

        return DB::transaction(function () use ($annee, $semestre, $niveau, $admin) {
            $classes = Classe::query()
                ->where('annee_scolaire_id', $annee->id)
                ->where('niveau_licence', $niveau)
                ->with(['etudiants' => function ($q) {
                    $q->whereHas('role', fn ($r) => $r->where('name', 'etudiant'))
                        ->orderBy('name');
                }])
                ->get();

            $lignes = 0;

            foreach ($classes as $classe) {
                $matieres = Matiere::query()
                    ->where('filiere_id', $classe->filiere_id)
                    ->where('niveau_licence', $classe->niveau_licence)
                    ->orderBy('libelle')
                    ->get();

                foreach ($classe->etudiants as $etudiant) {
                    foreach ($matieres as $matiere) {
                        $notes = Note::query()
                            ->where('etudiant_id', $etudiant->id)
                            ->where('matiere_id', $matiere->id)
                            ->where('semestre', $semestre)
                            ->where(function ($q) use ($annee) {
                                $q->where('annee_scolaire_id', $annee->id)
                                    ->orWhereNull('annee_scolaire_id');
                            })
                            ->get();

                        $calcul = $this->calcul->calculerPourNotes($notes);

                        SemestreBulletin::updateOrCreate(
                            [
                                'etudiant_id' => $etudiant->id,
                                'matiere_id' => $matiere->id,
                                'annee_scolaire_id' => $annee->id,
                                'niveau_licence' => $niveau,
                                'semestre' => $semestre,
                            ],
                            [
                                'classe_id' => $classe->id,
                                'moyenne_interrogations' => $calcul['moyenne_interrogations'],
                                'moyenne_devoirs' => $calcul['moyenne_devoirs'],
                                'note_classe' => $calcul['note_classe'],
                                'note_examen' => $calcul['note_examen'],
                                'note_finale' => $calcul['note_finale'],
                                'appreciation' => SemestreBulletin::appreciationPourNote($calcul['note_finale']),
                            ]
                        );

                        $lignes++;
                    }
                }
            }

            return SemestreCloture::create([
                'annee_scolaire_id' => $annee->id,
                'semestre' => $semestre,
                'niveau_licence' => $niveau,
                'cloture_par' => $admin->id,
                'cloture_le' => now(),
                'lignes_calculees' => $lignes,
            ]);
        });
    }
}
