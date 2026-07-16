<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'etudiant_id',
    'annee_scolaire_id',
    'classe_id',
    'niveau_licence',
    'filiere_code',
    'moyenne_semestre_1',
    'moyenne_semestre_2',
    'moyenne_annuelle',
    'decision',
    'statut',
    'est_active',
])]
class Inscription extends Model
{
    public const DECISION_PASSAGE = 'passage';
    public const DECISION_REDOUBLEMENT = 'redoublement';
    public const DECISION_DIPLOME = 'diplome';

    public const STATUT_INSCRIT = 'inscrit';
    public const STATUT_REDOUBLANT = 'redoublant';
    public const STATUT_PROMU = 'promu';
    public const STATUT_DIPLOME = 'diplome';

    protected function casts(): array
    {
        return [
            'moyenne_semestre_1' => 'float',
            'moyenne_semestre_2' => 'float',
            'moyenne_annuelle' => 'float',
            'est_active' => 'boolean',
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function getDecisionLabelAttribute(): string
    {
        return match ($this->decision) {
            self::DECISION_PASSAGE => 'Passage',
            self::DECISION_REDOUBLEMENT => 'Redoublement',
            self::DECISION_DIPLOME => 'Diplômé',
            default => '—',
        };
    }
}
