<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'etudiant_id',
    'annee_scolaire_id',
    'classe_id',
    'niveau_licence',
    'semestre',
    'moyenne_generale',
    'appreciation',
    'est_publie',
    'generer_par',
    'generer_le',
])]
class Bulletin extends Model
{
    protected function casts(): array
    {
        return [
            'est_publie' => 'boolean',
            'generer_le' => 'datetime',
            'moyenne_generale' => 'float',
            'semestre' => 'integer',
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

    public function genererPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generer_par');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(SemestreBulletin::class, 'etudiant_id', 'etudiant_id');
    }

    public function lignesSemestre()
    {
        return SemestreBulletin::query()
            ->where('etudiant_id', $this->etudiant_id)
            ->where('niveau_licence', $this->niveau_licence)
            ->where('semestre', $this->semestre)
            ->when($this->annee_scolaire_id, fn ($q) => $q->where('annee_scolaire_id', $this->annee_scolaire_id))
            ->with('matiere')
            ->get();
    }

    public function getMatriculeAttribute(): string
    {
        return str_pad((string) $this->etudiant_id, 6, '0', STR_PAD_LEFT);
    }
}
