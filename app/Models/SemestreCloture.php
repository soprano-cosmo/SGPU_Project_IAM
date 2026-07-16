<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'annee_scolaire_id',
    'semestre',
    'niveau_licence',
    'cloture_par',
    'cloture_le',
    'lignes_calculees',
])]
class SemestreCloture extends Model
{
    protected function casts(): array
    {
        return [
            'cloture_le' => 'datetime',
            'semestre' => 'integer',
            'lignes_calculees' => 'integer',
        ];
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }

    public static function estCloture(int $anneeScolaireId, int $semestre): bool
    {
        return static::query()
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->where('semestre', $semestre)
            ->exists();
    }

    public static function niveauPourSemestre(int $semestre): string
    {
        return match (true) {
            in_array($semestre, [1, 2], true) => 'L1',
            in_array($semestre, [3, 4], true) => 'L2',
            in_array($semestre, [5, 6], true) => 'L3',
            default => throw new \InvalidArgumentException("Semestre invalide : {$semestre}"),
        };
    }

    public static function semestresPourNiveau(string $niveau): array
    {
        return match ($niveau) {
            'L1' => [1, 2],
            'L2' => [3, 4],
            'L3' => [5, 6],
            default => [],
        };
    }
}
