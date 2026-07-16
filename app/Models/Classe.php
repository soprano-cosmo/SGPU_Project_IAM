<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['filiere_id', 'annee_scolaire_id', 'code', 'libelle', 'niveau', 'niveau_licence'])]
class Classe extends Model
{
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function etudiants(): HasMany
    {
        return $this->hasMany(User::class, 'classe_id');
    }

    /**
     * Récupère toutes les matières associées à cette classe (même filière + même niveau licence)
     */
    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class, 'filiere_id', 'filiere_id')
            ->where('niveau_licence', $this->niveau_licence);
    }

    public function emploisDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }
    
    public function professeurs(): HasMany
    {
        return $this->hasMany(User::class, 'classe_id')->whereHas('role', function($q) {
            $q->where('name', 'professeur');
        });
    }
}
