<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['libelle', 'date_debut', 'date_fin', 'actif'])]
class AnneeScolaire extends Model
{
    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'actif' => 'boolean',
        ];
    }

    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class);
    }

    public function semestreClotures(): HasMany
    {
        return $this->hasMany(SemestreCloture::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    public function bulletins(): HasMany
    {
        return $this->hasMany(Bulletin::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public static function active(): ?self
    {
        return static::query()->where('actif', true)->first();
    }

    public function scopeActive($query)
    {
        return $query->where('actif', true);
    }

    public function scopeArchives($query)
    {
        return $query->where('actif', false)->orderByDesc('date_debut');
    }
}
