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

#[Fillable(['role_id', 'name', 'email', 'password', 'first_login', 'needs_password_customization', 'classe_id', 'niveau_licence', 'profile_photo_path', 'is_active', 'statut_scolaire'])]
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
            'needs_password_customization' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * L'utilisateur doit obligatoirement définir un nouveau mot de passe.
     */
    public function mustCustomizePassword(): bool
    {
        return (bool) $this->needs_password_customization || (bool) $this->first_login;
    }

    public function parseNomPrenom(): array
    {
        $parts = preg_split('/\s+/', trim((string) $this->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) <= 1) {
            return [
                'prenom' => $parts[0] ?? '—',
                'nom' => '—',
            ];
        }

        return [
            'prenom' => array_shift($parts),
            'nom' => implode(' ', $parts),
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

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'etudiant_id');
    }

    public function inscriptionPourAnnee(int $anneeScolaireId): ?Inscription
    {
        return $this->inscriptions()->where('annee_scolaire_id', $anneeScolaireId)->first();
    }

    public function isDiplome(): bool
    {
        return $this->statut_scolaire === 'diplome';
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

    public function matieresAsProfesseur(): HasMany
    {
        return $this->hasMany(Matiere::class, 'professeur_id');
    }

    public function classesAsProfesseur()
    {
        $matieres = $this->matieresAsProfesseur()->get();
        $classeIds = collect();

        foreach ($matieres as $matiere) {
            $classes = Classe::where('filiere_id', $matiere->filiere_id)
                ->where('niveau_licence', $matiere->niveau_licence)
                ->pluck('id');
            $classeIds = $classeIds->merge($classes);
        }

        return Classe::whereIn('id', $classeIds->unique())->get();
    }

    /**
     * Récupère les matières associées à l'étudiant (selon sa classe)
     */
    public function matieres()
    {
        if (!$this->classe) {
            return collect();
        }
        return $this->classe->matieres();
    }

    public function bulletins(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Bulletin::class, 'etudiant_id');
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
