<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'annee_scolaire_id',
    'etudiant_id',
    'classe_id',
    'matiere_id',
    'niveau_licence',
    'semestre',
    'moyenne_interrogations',
    'moyenne_devoirs',
    'note_classe',
    'note_examen',
    'note_finale',
    'appreciation',
])]
class SemestreBulletin extends Model
{
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public static function appreciationPourNote(?float $note): ?string
    {
        if ($note === null) {
            return null;
        }

        return match (true) {
            $note >= 16 => 'Excellent',
            $note >= 14 => 'Très bien',
            $note >= 12 => 'Bien',
            $note >= 10 => 'Assez bien',
            $note >= 8 => 'Passable',
            default => 'Insuffisant',
        };
    }
}
