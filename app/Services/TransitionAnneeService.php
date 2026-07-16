<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\SemestreCloture;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransitionAnneeService
{
    /**
     * Vérifie que tous les étudiants de l'année source ont leurs 2 moyennes semestrielles.
     *
     * @return array{ok: bool, manquants: Collection, total: int, prets: int}
     */
    public function verifierPreconditions(?AnneeScolaire $anneeSource): array
    {
        if (!$anneeSource) {
            return [
                'ok' => true,
                'manquants' => collect(),
                'total' => 0,
                'prets' => 0,
                'message' => 'Aucune année source : première activation possible sans transition.',
            ];
        }

        $etudiants = $this->etudiantsDeLAnnee($anneeSource);
        $manquants = collect();

        foreach ($etudiants as $etudiant) {
            $niveau = $etudiant->niveau_licence;
            $semestres = SemestreCloture::semestresPourNiveau($niveau);

            if (count($semestres) !== 2) {
                $manquants->push([
                    'etudiant' => $etudiant,
                    'niveau' => $niveau,
                    'raisons' => ["Niveau invalide ou inconnu ({$niveau})."],
                ]);
                continue;
            }

            [$sImpair, $sPair] = $semestres;
            $raisons = [];

            $b1 = $this->bulletinValide($etudiant->id, $anneeSource->id, $niveau, $sImpair);
            $b2 = $this->bulletinValide($etudiant->id, $anneeSource->id, $niveau, $sPair);

            if (!$b1) {
                $raisons[] = "Moyenne manquante ou non publiée pour le Semestre {$sImpair}.";
            }
            if (!$b2) {
                $raisons[] = "Moyenne manquante ou non publiée pour le Semestre {$sPair}.";
            }

            if ($raisons) {
                $manquants->push([
                    'etudiant' => $etudiant,
                    'niveau' => $niveau,
                    'classe' => $etudiant->classe?->libelle,
                    'raisons' => $raisons,
                ]);
            }
        }

        $total = $etudiants->count();
        $prets = $total - $manquants->count();

        return [
            'ok' => $manquants->isEmpty(),
            'manquants' => $manquants,
            'total' => $total,
            'prets' => $prets,
            'message' => $manquants->isEmpty()
                ? "Tous les étudiants ({$total}) ont leurs moyennes S impair et S pair."
                : "{$manquants->count()} étudiant(s) bloquent la transition sur {$total}.",
        ];
    }

    /**
     * Active une année scolaire (nouvelle ou existante) avec transition complète.
     * Toute la transition est atomique.
     *
     * @return array{annee: AnneeScolaire, rapport: array}
     */
    public function activerAvecTransition(AnneeScolaire $anneeCible, User $admin): array
    {
        if ($anneeCible->actif) {
            throw new RuntimeException("L'année {$anneeCible->libelle} est déjà active.");
        }

        $anneeSource = AnneeScolaire::active();

        // Première année du système : simple activation
        if (!$anneeSource) {
            return DB::transaction(function () use ($anneeCible) {
                AnneeScolaire::where('actif', true)->update(['actif' => false]);
                $anneeCible->update(['actif' => true]);

                return [
                    'annee' => $anneeCible->fresh(),
                    'rapport' => [
                        'mode' => 'premiere_activation',
                        'promus' => 0,
                        'redoublants' => 0,
                        'diplomes' => 0,
                        'classes_creees' => 0,
                    ],
                ];
            });
        }

        if ($anneeSource->id === $anneeCible->id) {
            throw new RuntimeException('Année source et cible identiques.');
        }

        $check = $this->verifierPreconditions($anneeSource);
        if (!$check['ok']) {
            throw new TransitionBloqueeException(
                $check['message'],
                $check['manquants']
            );
        }

        return DB::transaction(function () use ($anneeSource, $anneeCible) {
            // 1. Cloner les classes de l'année source vers la cible
            $classesMap = $this->clonerClasses($anneeSource, $anneeCible);

            // 2. Passage / redoublement / diplôme
            $rapport = [
                'mode' => 'transition',
                'promus' => 0,
                'redoublants' => 0,
                'diplomes' => 0,
                'classes_creees' => $classesMap->count(),
                'details' => [],
            ];

            $etudiants = $this->etudiantsDeLAnnee($anneeSource);

            foreach ($etudiants as $etudiant) {
                $detail = $this->traiterEtudiant($etudiant, $anneeSource, $anneeCible, $classesMap);
                $rapport['details'][] = $detail;
                $rapport[$detail['compteur']]++;
            }

            // 3. Archivage de l'année source + activation cible
            $anneeSource->update(['actif' => false]);
            AnneeScolaire::where('id', '!=', $anneeCible->id)->update(['actif' => false]);
            $anneeCible->update(['actif' => true]);

            // 4. Nouvelle année : aucun professeur affecté par défaut
            Matiere::query()->update(['professeur_id' => null]);

            // 5. Clôturer les inscriptions de l'année source
            Inscription::where('annee_scolaire_id', $anneeSource->id)
                ->update(['est_active' => false]);

            return [
                'annee' => $anneeCible->fresh(),
                'rapport' => $rapport,
            ];
        });
    }

    /**
     * @return Collection<int, User>
     */
    public function etudiantsDeLAnnee(AnneeScolaire $annee): Collection
    {
        $viaInscription = User::query()
            ->whereHas('role', fn ($q) => $q->where('name', 'etudiant'))
            ->where('statut_scolaire', 'actif')
            ->whereHas('inscriptions', fn ($q) => $q
                ->where('annee_scolaire_id', $annee->id)
                ->where('est_active', true)
                ->where('statut', '!=', Inscription::STATUT_DIPLOME))
            ->with(['classe.filiere', 'inscriptions' => fn ($q) => $q->where('annee_scolaire_id', $annee->id)])
            ->orderBy('name')
            ->get();

        if ($viaInscription->isNotEmpty()) {
            return $viaInscription;
        }

        // Fallback : étudiants rattachés aux classes de l'année
        return User::query()
            ->whereHas('role', fn ($q) => $q->where('name', 'etudiant'))
            ->where('statut_scolaire', 'actif')
            ->whereHas('classe', fn ($q) => $q->where('annee_scolaire_id', $annee->id))
            ->with('classe.filiere')
            ->orderBy('name')
            ->get();
    }

    private function bulletinValide(int $etudiantId, int $anneeId, string $niveau, int $semestre): bool
    {
        return Bulletin::query()
            ->where('etudiant_id', $etudiantId)
            ->where('annee_scolaire_id', $anneeId)
            ->where('niveau_licence', $niveau)
            ->where('semestre', $semestre)
            ->where('est_publie', true)
            ->whereNotNull('moyenne_generale')
            ->exists();
    }

    private function moyenneBulletin(int $etudiantId, int $anneeId, string $niveau, int $semestre): ?float
    {
        $b = Bulletin::query()
            ->where('etudiant_id', $etudiantId)
            ->where('annee_scolaire_id', $anneeId)
            ->where('niveau_licence', $niveau)
            ->where('semestre', $semestre)
            ->where('est_publie', true)
            ->first();

        return $b?->moyenne_generale !== null ? (float) $b->moyenne_generale : null;
    }

    /**
     * @return Collection<string, Classe> keyed by "{filiere_id}|{niveau_licence}"
     */
    private function clonerClasses(AnneeScolaire $source, AnneeScolaire $cible): Collection
    {
        $map = collect();

        $classesSource = Classe::where('annee_scolaire_id', $source->id)->with('filiere')->get();

        foreach ($classesSource as $classe) {
            $nouvelle = Classe::firstOrCreate(
                [
                    'annee_scolaire_id' => $cible->id,
                    'filiere_id' => $classe->filiere_id,
                    'niveau_licence' => $classe->niveau_licence,
                    'code' => $classe->code,
                ],
                [
                    'libelle' => $classe->libelle,
                    'niveau' => $classe->niveau,
                ]
            );

            $map->put($this->classeKey($classe->filiere_id, $classe->niveau_licence), $nouvelle);
        }

        // S'assurer qu'il existe une classe L2/L3 pour chaque filière ayant L1/L2 (promotions)
        foreach (Filiere::all() as $filiere) {
            foreach (['L1', 'L2', 'L3'] as $niveau) {
                $key = $this->classeKey($filiere->id, $niveau);
                if ($map->has($key)) {
                    continue;
                }

                // Créer si une classe du niveau inférieur existe (besoin pour promotions)
                $besoin = match ($niveau) {
                    'L2' => $map->has($this->classeKey($filiere->id, 'L1')),
                    'L3' => $map->has($this->classeKey($filiere->id, 'L2')),
                    default => false,
                };

                if (!$besoin) {
                    continue;
                }

                $code = strtoupper($niveau . '-' . preg_replace('/\s+/', '', $filiere->code));
                $nouvelle = Classe::firstOrCreate(
                    [
                        'annee_scolaire_id' => $cible->id,
                        'filiere_id' => $filiere->id,
                        'niveau_licence' => $niveau,
                        'code' => $code,
                    ],
                    [
                        'libelle' => "{$niveau} {$filiere->libelle}",
                        'niveau' => (int) substr($niveau, 1),
                    ]
                );
                $map->put($key, $nouvelle);
            }
        }

        return $map;
    }

    private function classeKey(int $filiereId, string $niveau): string
    {
        return "{$filiereId}|{$niveau}";
    }

    /**
     * @param  Collection<string, Classe>  $classesMap
     * @return array{compteur: string, etudiant: string, decision: string, moyenne: ?float}
     */
    private function traiterEtudiant(
        User $etudiant,
        AnneeScolaire $anneeSource,
        AnneeScolaire $anneeCible,
        Collection $classesMap
    ): array {
        $niveau = $etudiant->niveau_licence;
        [$s1, $s2] = SemestreCloture::semestresPourNiveau($niveau);

        $m1 = $this->moyenneBulletin($etudiant->id, $anneeSource->id, $niveau, $s1);
        $m2 = $this->moyenneBulletin($etudiant->id, $anneeSource->id, $niveau, $s2);
        $moyenneAnnuelle = round((($m1 ?? 0) + ($m2 ?? 0)) / 2, 2);

        $filiereId = $etudiant->classe?->filiere_id;
        $filiereCode = $etudiant->classe?->filiere?->code;

        // Mettre à jour l'inscription source avec les moyennes / décision
        $inscriptionSource = Inscription::updateOrCreate(
            [
                'etudiant_id' => $etudiant->id,
                'annee_scolaire_id' => $anneeSource->id,
            ],
            [
                'classe_id' => $etudiant->classe_id,
                'niveau_licence' => $niveau,
                'filiere_code' => $filiereCode,
                'moyenne_semestre_1' => $m1,
                'moyenne_semestre_2' => $m2,
                'moyenne_annuelle' => $moyenneAnnuelle,
                'est_active' => false,
            ]
        );

        if ($moyenneAnnuelle >= 10) {
            if ($niveau === 'L3') {
                $inscriptionSource->update([
                    'decision' => Inscription::DECISION_DIPLOME,
                    'statut' => Inscription::STATUT_DIPLOME,
                ]);

                $etudiant->update([
                    'classe_id' => null,
                    'statut_scolaire' => 'diplome',
                ]);

                Inscription::create([
                    'etudiant_id' => $etudiant->id,
                    'annee_scolaire_id' => $anneeCible->id,
                    'classe_id' => null,
                    'niveau_licence' => 'L3',
                    'filiere_code' => $filiereCode,
                    'decision' => Inscription::DECISION_DIPLOME,
                    'statut' => Inscription::STATUT_DIPLOME,
                    'moyenne_annuelle' => $moyenneAnnuelle,
                    'est_active' => false,
                ]);

                return [
                    'compteur' => 'diplomes',
                    'etudiant' => $etudiant->name,
                    'decision' => 'Diplômé (Licence)',
                    'moyenne' => $moyenneAnnuelle,
                ];
            }

            $niveauSuivant = match ($niveau) {
                'L1' => 'L2',
                'L2' => 'L3',
                default => $niveau,
            };

            $classeCible = $filiereId
                ? $classesMap->get($this->classeKey($filiereId, $niveauSuivant))
                : null;

            if (!$classeCible) {
                throw new RuntimeException(
                    "Classe cible introuvable pour {$etudiant->name} ({$niveau} → {$niveauSuivant})."
                );
            }

            $inscriptionSource->update([
                'decision' => Inscription::DECISION_PASSAGE,
                'statut' => Inscription::STATUT_PROMU,
            ]);

            $etudiant->update([
                'classe_id' => $classeCible->id,
                'niveau_licence' => $niveauSuivant,
                'statut_scolaire' => 'actif',
            ]);

            Inscription::create([
                'etudiant_id' => $etudiant->id,
                'annee_scolaire_id' => $anneeCible->id,
                'classe_id' => $classeCible->id,
                'niveau_licence' => $niveauSuivant,
                'filiere_code' => $filiereCode,
                'statut' => Inscription::STATUT_PROMU,
                'est_active' => true,
            ]);

            return [
                'compteur' => 'promus',
                'etudiant' => $etudiant->name,
                'decision' => "Passage {$niveau} → {$niveauSuivant}",
                'moyenne' => $moyenneAnnuelle,
            ];
        }

        // Redoublement
        $classeCible = $filiereId
            ? $classesMap->get($this->classeKey($filiereId, $niveau))
            : null;

        if (!$classeCible) {
            throw new RuntimeException(
                "Classe de redoublement introuvable pour {$etudiant->name} ({$niveau})."
            );
        }

        $inscriptionSource->update([
            'decision' => Inscription::DECISION_REDOUBLEMENT,
            'statut' => Inscription::STATUT_REDOUBLANT,
        ]);

        $etudiant->update([
            'classe_id' => $classeCible->id,
            'niveau_licence' => $niveau,
            'statut_scolaire' => 'actif',
        ]);

        Inscription::create([
            'etudiant_id' => $etudiant->id,
            'annee_scolaire_id' => $anneeCible->id,
            'classe_id' => $classeCible->id,
            'niveau_licence' => $niveau,
            'filiere_code' => $filiereCode,
            'statut' => Inscription::STATUT_REDOUBLANT,
            'est_active' => true,
        ]);

        return [
            'compteur' => 'redoublants',
            'etudiant' => $etudiant->name,
            'decision' => "Redoublement {$niveau}",
            'moyenne' => $moyenneAnnuelle,
        ];
    }
}
