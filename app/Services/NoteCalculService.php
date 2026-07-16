<?php

namespace App\Services;

use App\Models\Note;
use Illuminate\Support\Collection;

class NoteCalculService
{
    /**
     * Note de Classe (CC) = ((Moyenne devoirs × 2) + Moyenne interrogations) / 3
     * Fallback : moyenne disponible seule si l'autre type est absent.
     */
    public function calculerNoteClasse(?float $moyenneDevoirs, ?float $moyenneInterrogations): ?float
    {
        if ($moyenneDevoirs !== null && $moyenneInterrogations !== null) {
            return round((($moyenneDevoirs * 2) + $moyenneInterrogations) / 3, 2);
        }

        if ($moyenneDevoirs !== null) {
            return round($moyenneDevoirs, 2);
        }

        if ($moyenneInterrogations !== null) {
            return round($moyenneInterrogations, 2);
        }

        return null;
    }

    /**
     * Note Finale = ((Note de Classe × 2) + Note d'Examen) / 3
     */
    public function calculerNoteFinale(?float $noteClasse, ?float $noteExamen): ?float
    {
        if ($noteClasse === null || $noteExamen === null) {
            return null;
        }

        return round((($noteClasse * 2) + $noteExamen) / 3, 2);
    }

    /**
     * @return array{moyenne_interrogations: ?float, moyenne_devoirs: ?float, note_classe: ?float, note_examen: ?float, note_finale: ?float}
     */
    public function calculerPourNotes(Collection $notes): array
    {
        $interrogations = $notes->where('type', 'interrogation');
        $devoirs = $notes->where('type', 'devoir');
        $examen = $notes->where('type', 'semestre')->sortByDesc('id')->first();

        $moyenneInterrogations = $interrogations->isNotEmpty()
            ? round((float) $interrogations->avg('valeur'), 2)
            : null;

        $moyenneDevoirs = $devoirs->isNotEmpty()
            ? round((float) $devoirs->avg('valeur'), 2)
            : null;

        $noteExamen = $examen ? round((float) $examen->valeur, 2) : null;
        $noteClasse = $this->calculerNoteClasse($moyenneDevoirs, $moyenneInterrogations);
        $noteFinale = $this->calculerNoteFinale($noteClasse, $noteExamen);

        return [
            'moyenne_interrogations' => $moyenneInterrogations,
            'moyenne_devoirs' => $moyenneDevoirs,
            'note_classe' => $noteClasse,
            'note_examen' => $noteExamen,
            'note_finale' => $noteFinale,
        ];
    }

    /**
     * Moyenne générale pondérée = Σ(note_finale × coef) / Σ(coef)
     *
     * @param  Collection<int, object{note_finale: ?float|string, coefficient: float|int|string}>  $lignes
     */
    public function calculerMoyenneGenerale(Collection $lignes): ?float
    {
        $sommeNotes = 0.0;
        $sommeCoef = 0.0;

        foreach ($lignes as $ligne) {
            $note = $ligne->note_finale ?? null;
            $coef = (float) ($ligne->coefficient ?? 0);

            if ($note === null || $coef <= 0) {
                continue;
            }

            $sommeNotes += ((float) $note) * $coef;
            $sommeCoef += $coef;
        }

        if ($sommeCoef <= 0) {
            return null;
        }

        return round($sommeNotes / $sommeCoef, 2);
    }
}
