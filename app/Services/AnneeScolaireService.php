<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AnneeScolaireService
{
    /**
     * Crée une année scolaire. Si $activer=true, lance la transition complète.
     *
     * @return array{annee: AnneeScolaire, transition: ?array}
     */
    public function creer(array $data, bool $activer, ?\App\Models\User $admin = null): array
    {
        if (AnneeScolaire::where('libelle', $data['libelle'])->exists()) {
            throw ValidationException::withMessages([
                'libelle' => 'Cette année scolaire existe déjà.',
            ]);
        }

        return DB::transaction(function () use ($data, $activer, $admin) {
            $annee = AnneeScolaire::create([
                'libelle' => $data['libelle'],
                'date_debut' => $data['date_debut'],
                'date_fin' => $data['date_fin'],
                'actif' => false,
            ]);

            $transition = null;
            if ($activer) {
                if (!$admin) {
                    throw new RuntimeException('Administrateur requis pour activer une année.');
                }
                $transition = app(TransitionAnneeService::class)->activerAvecTransition($annee, $admin);
            }

            return [
                'annee' => $annee->fresh(),
                'transition' => $transition,
            ];
        });
    }

    public function mettreAJour(AnneeScolaire $annee, array $data): AnneeScolaire
    {
        // Interdiction de désactiver via simple update (utiliser la transition)
        if ($annee->actif && empty($data['keep_active'])) {
            // On autorise la mise à jour des dates/libellé sans toucher actif
        }

        $annee->update([
            'libelle' => $data['libelle'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
        ]);

        return $annee->fresh();
    }

    public function supprimer(AnneeScolaire $annee): void
    {
        if ($annee->actif) {
            throw new RuntimeException("Impossible de supprimer l'année scolaire active.");
        }

        if ($annee->inscriptions()->exists() || $annee->bulletins()->exists() || $annee->classes()->exists()) {
            throw new RuntimeException(
                "Impossible de supprimer « {$annee->libelle} » : des données y sont encore rattachées (classes, inscriptions ou bulletins)."
            );
        }

        $annee->delete();
    }
}
