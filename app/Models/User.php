<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['role_id', 'name', 'email', 'password', 'first_login', 'classe_id', 'niveau_licence', 'profile_photo_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'first_login' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function annonces(): HasMany
    {
        return $this->hasMany(Annonce::class);
    }

    public function notesAsEtudiant(): HasMany
    {
        return $this->hasMany(Note::class, 'etudiant_id');
    }

    public function notesAsProfesseur(): HasMany
    {
        return $this->hasMany(Note::class, 'professeur_id');
    }

    public function presencesAsProfesseur(): HasMany
    {
        return $this->hasMany(Presence::class, 'professeur_id');
    }

    public function presencesAsEtudiant(): HasMany
    {
        return $this->hasMany(Presence::class, 'etudiant_id');
    }

    public function matiereAsProfesseur(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Matiere::class, 'professeur_id');
    }

    public function classeMatieres(): HasMany
    {
        return $this->hasMany(\Illuminate\Database\Eloquent\Model::class, 'professeur_id', 'id')->from('classe_matieres');
    }

    public function matieresAsProfesseur()
    {
        return $this->belongsToMany(Matiere::class, 'classe_matieres', 'professeur_id', 'matiere_id')
            ->withPivot('classe_id')
            ->withTimestamps();
    }

    public function classesAsProfesseur()
    {
        return $this->belongsToMany(Classe::class, 'classe_matieres', 'professeur_id', 'classe_id')
            ->withPivot('matiere_id')
            ->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->role->name === 'admin';
    }

    public function isProfesseur(): bool
    {
        return $this->role->name === 'professeur';
    }

    public function isEtudiant(): bool
    {
        return $this->role->name === 'etudiant';
    }

    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo_path) {
            return asset('storage/' . $this->profile_photo_path);
        }
        
        // Fallback to initials
        return null;
    }

    /**
     * Determine if this user is the super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->email === \Database\Seeders\SuperAdminSeeder::SUPER_ADMIN_EMAIL;
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            if ($user->isSuperAdmin()) {
                abort(403, 'Impossible de supprimer le compte super administrateur !');
            }
        });
    }
}
