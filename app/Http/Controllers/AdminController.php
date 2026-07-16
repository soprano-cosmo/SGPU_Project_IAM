<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Annonce;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Presence;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::count();
        $classes = Classe::count();
        $filieres = Filiere::count();
        $annonces = Annonce::latest()->take(5)->get();

        return view('admin.dashboard', compact('users', 'classes', 'filieres', 'annonces'));
    }

    public function users()
    {
        $users = User::with('role', 'classe')->get();
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function getUsers(Request $request)
    {
        $query = User::with('role', 'classe');

        if ($request->has('role_id') && $request->role_id) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->has('search') && $request->search) {
            $searchTerm = trim($request->search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('email', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        $users = $query->get();
        return response()->json($users);
    }

    public function createUser()
    {
        $roles = Role::all();
        $classes = Classe::all();
        return view('admin.users.create', compact('roles', 'classes'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role_id' => 'required|exists:roles,id',
            'classe_id' => 'nullable|exists:classes,id',
            'niveau_licence' => 'required|in:L1,L2,L3',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'classe_id' => $request->classe_id,
            'niveau_licence' => $request->niveau_licence,
            'password' => null,
            'first_login' => true,
        ];

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        User::create($data);

        return redirect()->route('admin.users')->with('success', 'Utilisateur créé avec succès.');
    }

    public function editUser(User $user)
    {
        $roles = Role::all();
        $classes = Classe::all();
        return view('admin.users.edit', compact('user', 'roles', 'classes'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'classe_id' => 'nullable|exists:classes,id',
            'niveau_licence' => 'required|in:L1,L2,L3',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'role_id', 'classe_id', 'niveau_licence']);

        if ($request->hasFile('profile_photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->profile_photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_photo_path);
            }
            $data['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function toggleActive(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active,
        ]);
        return redirect()->route('admin.users')->with('success', 'Statut de l\'utilisateur mis à jour avec succès.');
    }

    public function filieres()
    {
        $filieres = Filiere::with('matieres', 'classes')->get();
        return view('admin.filieres.index', compact('filieres'));
    }

    public function createFiliere()
    {
        return view('admin.filieres.create');
    }

    public function storeFiliere(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:filieres',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Filiere::create($request->all());

        return redirect()->route('admin.filieres')->with('success', 'Filière créée avec succès.');
    }

    public function editFiliere(Filiere $filiere)
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function updateFiliere(Request $request, Filiere $filiere)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:filieres,code,' . $filiere->id,
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $filiere->update($request->all());

        return redirect()->route('admin.filieres')->with('success', 'Filière mise à jour avec succès.');
    }

    public function destroyFiliere(Filiere $filiere)
    {
        $filiere->delete();
        return redirect()->route('admin.filieres')->with('success', 'Filière supprimée avec succès.');
    }

    public function classes()
    {
        $classes = Classe::with('filiere', 'anneeScolaire', 'etudiants')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function createClasse()
    {
        $filieres = Filiere::all();
        $anneesScolaires = AnneeScolaire::all();
        return view('admin.classes.create', compact('filieres', 'anneesScolaires'));
    }

    public function storeClasse(Request $request)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'code' => 'required|string|max:255|unique:classes',
            'libelle' => 'required|string|max:255',
            'niveau' => 'required|integer',
            'niveau_licence' => 'required|in:L1,L2,L3',
        ]);

        Classe::create($request->all());

        return redirect()->route('admin.classes')->with('success', 'Classe créée avec succès.');
    }

    public function editClasse(Classe $classe)
    {
        $filieres = Filiere::all();
        $anneesScolaires = AnneeScolaire::all();
        return view('admin.classes.edit', compact('classe', 'filieres', 'anneesScolaires'));
    }

    public function updateClasse(Request $request, Classe $classe)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'code' => 'required|string|max:255|unique:classes,code,' . $classe->id,
            'libelle' => 'required|string|max:255',
            'niveau' => 'required|integer',
            'niveau_licence' => 'required|in:L1,L2,L3',
        ]);

        $classe->update($request->all());

        return redirect()->route('admin.classes')->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroyClasse(Classe $classe)
    {
        $classe->delete();
        return redirect()->route('admin.classes')->with('success', 'Classe supprimée avec succès.');
    }

    public function matieres()
    {
        $matieres = Matiere::with('filiere', 'professeur')->get();
        return view('admin.matieres.index', compact('matieres'));
    }

    public function createMatiere()
    {
        $filieres = Filiere::all();
        $professeursDisponibles = User::whereHas('role', function ($q) {
            $q->where('name', 'professeur');
        })->whereDoesntHave('matiereAsProfesseur')->get();
        return view('admin.matieres.create', compact('filieres', 'professeursDisponibles'));
    }

    public function storeMatiere(Request $request)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'code' => 'required|string|max:255|unique:matieres',
            'libelle' => 'required|string|max:255',
            'coefficient' => 'required|integer|min:1',
            'niveau_licence' => 'required|in:L1,L2,L3',
            'professeur_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $professeur = User::find($value);
                    if (!$professeur || !$professeur->isProfesseur()) {
                        return $fail('Ce professeur n\'est pas valide.');
                    }
                    if (Matiere::where('professeur_id', $value)->exists()) {
                        return $fail('Ce professeur est déjà assigné à une matière.');
                    }
                }
            ]
        ]);

        Matiere::create($request->all());

        return redirect()->route('admin.matieres')->with('success', 'Matière créée avec succès.');
    }

    public function editMatiere(Matiere $matiere)
    {
        $filieres = Filiere::all();
        $professeursDisponibles = User::whereHas('role', function ($q) {
            $q->where('name', 'professeur');
        })->whereDoesntHave('matiereAsProfesseur', function ($q) use ($matiere) {
            $q->where('id', '!=', $matiere->id);
        })->get();
        return view('admin.matieres.edit', compact('matiere', 'filieres', 'professeursDisponibles'));
    }

    public function updateMatiere(Request $request, Matiere $matiere)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'code' => 'required|string|max:255|unique:matieres,code,' . $matiere->id,
            'libelle' => 'required|string|max:255',
            'coefficient' => 'required|integer|min:1',
            'niveau_licence' => 'required|in:L1,L2,L3',
            'professeur_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) use ($matiere) {
                    $professeur = User::find($value);
                    if (!$professeur || !$professeur->isProfesseur()) {
                        return $fail('Ce professeur n\'est pas valide.');
                    }
                    if (Matiere::where('professeur_id', $value)->where('id', '!=', $matiere->id)->exists()) {
                        return $fail('Ce professeur est déjà assigné à une autre matière.');
                    }
                }
            ]
        ]);

        $matiere->update($request->all());

        return redirect()->route('admin.matieres')->with('success', 'Matière mise à jour avec succès.');
    }

    public function destroyMatiere(Matiere $matiere)
    {
        $matiere->delete();
        return redirect()->route('admin.matieres')->with('success', 'Matière supprimée avec succès.');
    }

    public function annonces()
    {
        $annonces = Annonce::with('user')->latest()->get();
        return view('admin.annonces.index', compact('annonces'));
    }

    public function createAnnonce()
    {
        return view('admin.annonces.create');
    }

    public function storeAnnonce(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Annonce::create([
            'user_id' => auth()->id(),
            'titre' => $request->titre,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.annonces')->with('success', 'Annonce créée avec succès.');
    }

    public function editAnnonce(Annonce $annonce)
    {
        return view('admin.annonces.edit', compact('annonce'));
    }

    public function updateAnnonce(Request $request, Annonce $annonce)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $annonce->update($request->only(['titre', 'description']));

        return redirect()->route('admin.annonces')->with('success', 'Annonce mise à jour avec succès.');
    }

    public function destroyAnnonce(Annonce $annonce)
    {
        $annonce->delete();
        return redirect()->route('admin.annonces')->with('success', 'Annonce supprimée avec succès.');
    }

    public function emploisDuTemps()
    {
        $classes = Classe::with('emploisDuTemps.matiere', 'emploisDuTemps.professeur')->get();
        return view('admin.emplois-du-temps.index', compact('classes'));
    }

    // API endpoint: get matieres + professeur for a selected classe
    public function getClasseMatieres(Classe $classe)
    {
        $matieres = $classe->matieres()
            ->withPivot('professeur_id')
            ->get()
            ->map(function ($matiere) {
                $professeur = User::find($matiere->pivot->professeur_id);
                return [
                    'id' => $matiere->id,
                    'libelle' => $matiere->libelle,
                    'professeur_id' => $matiere->pivot->professeur_id,
                    'professeur_name' => $professeur ? $professeur->name : 'Aucun professeur',
                ];
            });

        return response()->json($matieres);
    }

    // API endpoint: get emploi du temps for a specific classe
    public function getClasseEmploiDuTemps(Classe $classe)
    {
        $emplois = $classe->emploisDuTemps()
            ->with(['matiere', 'professeur'])
            ->get()
            ->groupBy('jour');

        return response()->json($emplois);
    }

    public function storeEmploiDuTemps(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'matiere_id' => 'required|exists:matieres,id',
            'jour' => 'required|string|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'salle' => 'nullable|string|max:255',
        ]);

        // Validate max 3 courses per day for this classe
        $coursParJour = EmploiDuTemps::where('classe_id', $request->classe_id)
            ->where('jour', $request->jour)
            ->count();

        if ($coursParJour >= 3) {
            return back()->withErrors(['jour' => 'Maximum 3 cours par jour et par classe autorisés.'])->withInput();
        }

        // Get professeur_id from classe_matieres pivot table (auto-deduce)
        $classeMatiere = DB::table('classe_matieres')
            ->where('classe_id', $request->classe_id)
            ->where('matiere_id', $request->matiere_id)
            ->first();

        if (!$classeMatiere) {
            return back()->withErrors(['matiere_id' => 'Cette matière n\'est pas affectée à cette classe.'])->withInput();
        }

        EmploiDuTemps::create([
            'classe_id' => $request->classe_id,
            'matiere_id' => $request->matiere_id,
            'professeur_id' => $classeMatiere->professeur_id,
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'salle' => $request->salle,
        ]);

        return redirect()->route('admin.emplois-du-temps')->with('success', 'Emploi du temps ajouté avec succès.');
    }

    public function destroyEmploiDuTemps(EmploiDuTemps $emploiDuTemps)
    {
        $emploiDuTemps->delete();
        return redirect()->route('admin.emplois-du-temps')->with('success', 'Emploi du temps supprimé avec succès.');
    }

    public function affecterMatieres()
    {
        $classes = Classe::with('matieres', 'filiere')->get();
        $matieres = Matiere::all();
        $professeurs = User::whereHas('role', function ($q) {
            $q->where('name', 'professeur');
        })->get();
        return view('admin.affecter-matieres', compact('classes', 'matieres', 'professeurs'));
    }

    public function storeAffectationMatiere(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:users,id',
        ]);

        DB::table('classe_matieres')->updateOrInsert(
            [
                'classe_id' => $request->classe_id,
                'matiere_id' => $request->matiere_id,
            ],
            [
                'professeur_id' => $request->professeur_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return redirect()->route('admin.affecter-matieres')->with('success', 'Matière affectée avec succès.');
    }

    public function notesEtudiants()
    {
        // Get all semesters present in notes (distinct values)
        $semestres = Note::select('semestre')->distinct()->orderBy('semestre')->pluck('semestre');
        return view('admin.notes-etudiants', compact('semestres'));
    }

    // API endpoint: get classes that have notes for a given semester
    public function getClassesBySemestre($semestre)
    {
        $classes = Classe::whereHas('etudiants.notesAsEtudiant', function($query) use ($semestre) {
            $query->where('semestre', $semestre);
        })->with('filiere')->get(['id', 'libelle', 'filiere_id']);
        
        return response()->json($classes);
    }

    // API endpoint: get matieres taught in a given class for a given semester that have notes
    public function getMatieresByClasseAndSemestre($classeId, $semestre)
    {
        $matieres = Matiere::whereHas('notes', function($query) use ($classeId, $semestre) {
            $query->where('semestre', $semestre)
                  ->whereHas('etudiant', function($q) use ($classeId) {
                      $q->where('classe_id', $classeId);
                  });
        })->get(['id', 'libelle']);
        
        return response()->json($matieres);
    }

    // API endpoint: get actual notes for selected classe, matiere, and semestre
    public function getNotesByClasseMatiereSemestre($classeId, $matiereId, $semestre)
    {
        $notes = Note::where('matiere_id', $matiereId)
                    ->where('semestre', $semestre)
                    ->whereHas('etudiant', function($query) use ($classeId) {
                        $query->where('classe_id', $classeId);
                    })
                    ->with(['etudiant', 'professeur'])
                    ->get();
        
        return response()->json($notes);
    }

    public function anneeScolaires()
    {
        $anneesScolaires = AnneeScolaire::all();
        return view('admin.annees-scolaires.index', compact('anneesScolaires'));
    }

    public function createAnneeScolaire()
    {
        return view('admin.annees-scolaires.create');
    }

    public function storeAnneeScolaire(Request $request)
    {
        $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:255',
                'regex:/^\d{4}-\d{4}$/',
            ],
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        if ($request->has('actif') && $request->actif) {
            AnneeScolaire::where('actif', true)->update(['actif' => false]);
        }

        AnneeScolaire::create([
            'libelle' => $request->libelle,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'actif' => $request->has('actif') ? true : false,
        ]);

        return redirect()->route('admin.annees-scolaires')->with('success', 'Année scolaire créée avec succès.');
    }

    public function editAnneeScolaire(AnneeScolaire $anneeScolaire)
    {
        return view('admin.annees-scolaires.edit', compact('anneeScolaire'));
    }

    public function updateAnneeScolaire(Request $request, AnneeScolaire $anneeScolaire)
    {
        $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:255',
                'regex:/^\d{4}-\d{4}$/',
            ],
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        if ($request->has('actif') && $request->actif) {
            AnneeScolaire::where('actif', true)->update(['actif' => false]);
        }

        $anneeScolaire->update([
            'libelle' => $request->libelle,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'actif' => $request->has('actif') ? true : false,
        ]);

        return redirect()->route('admin.annees-scolaires')->with('success', 'Année scolaire mise à jour avec succès.');
    }

    public function destroyAnneeScolaire(AnneeScolaire $anneeScolaire)
    {
        $anneeScolaire->delete();
        return redirect()->route('admin.annees-scolaires')->with('success', 'Année scolaire supprimée avec succès.');
    }

    public function presences()
    {
        $classes = Classe::all();
        return view('admin.presences.index', compact('classes'));
    }

    // API endpoint: get all classes
    public function getClasses()
    {
        $classes = Classe::with('filiere')->get();
        return response()->json($classes);
    }

    // API endpoint: get matieres for a specific class
    public function getMatieresForClass(Classe $classe)
    {
        $matieres = $classe->matieres;
        return response()->json($matieres);
    }

    // API endpoint: get presences grouped by date for a class and matiere
    public function getPresencesByClasseAndMatiere(Classe $classe, Matiere $matiere)
    {
        $presences = Presence::with('etudiant', 'classe', 'matiere', 'professeur')
            ->where('classe_id', $classe->id)
            ->where('matiere_id', $matiere->id)
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy('date');

        return response()->json($presences);
    }

    public function editPresence(Presence $presence)
    {
        return view('admin.presences.edit', compact('presence'));
    }

    public function updatePresence(Request $request, Presence $presence)
    {
        $request->validate([
            'statut' => 'required|in:present,absent,retard',
        ]);

        $presence->update([
            'statut' => $request->statut,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'presence' => $presence->load(['etudiant', 'classe', 'matiere', 'professeur'])]);
        }

        return redirect()->route('admin.presences')->with('success', 'Présence mise à jour avec succès.');
    }

    public function destroyPresence(Presence $presence)
    {
        $presence->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.presences')->with('success', 'Présence supprimée avec succès.');
    }

    public function editNote(Note $note)
    {
        return view('admin.notes.edit', compact('note'));
    }

    public function updateNote(Request $request, Note $note)
    {
        $request->validate([
            'valeur' => 'required|numeric|min:0|max:20',
            'type' => 'required|in:devoir,examen,interrogation,projet',
            'commentaire' => 'nullable|string',
        ]);

        $note->update($request->only(['valeur', 'type', 'commentaire']));

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'note' => $note->load(['etudiant', 'professeur'])]);
        }

        return redirect()->route('admin.notes-etudiants')->with('success', 'Note mise à jour avec succès.');
    }

    public function destroyNote(Note $note)
    {
        $note->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.notes-etudiants')->with('success', 'Note supprimée avec succès.');
    }
}
