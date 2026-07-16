<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Annonce;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfesseurController extends Controller
{
    public function dashboard()
    {
        $professeur = auth()->user();
        $classes = $professeur->classesAsProfesseur(); // Déjà une Collection !
        $matieres = $professeur->matieresAsProfesseur()->get();
        $annonces = Annonce::latest()->get();

        return view('professeur.dashboard', compact('classes', 'matieres', 'annonces'));
    }

    public function notes()
    {
        $professeur = auth()->user();
        
        // Récupérer toutes les matières du professeur et les classes correspondantes (même filière et niveau licence)
        $matieres = Matiere::where('professeur_id', $professeur->id)->get();
        $assignments = [];

        foreach ($matieres as $matiere) {
            $classes = Classe::where('filiere_id', $matiere->filiere_id)
                ->where('niveau_licence', $matiere->niveau_licence)
                ->get();
            
            foreach ($classes as $classe) {
                $assignments[] = (object)[
                    'classe_id' => $classe->id,
                    'matiere_id' => $matiere->id,
                    'classe_libelle' => $classe->libelle,
                    'classe_niveau' => $classe->niveau_licence,
                    'matiere_libelle' => $matiere->libelle,
                ];
            }
        }

        // Récupérer l'historique des notes de ce professeur avec les relations
        $notesHistory = $professeur->notesAsProfesseur()
            ->with(['etudiant', 'matiere'])
            ->latest()
            ->get();

        return view('professeur.notes', compact('assignments', 'notesHistory'));
    }

    public function structuredNotes()
    {
        $niveaux = ['L1', 'L2', 'L3'];
        return view('professeur.structured-notes', compact('niveaux'));
    }

    // API: Récupérer les niveaux disponibles pour le professeur
    public function getAvailableNiveaux()
    {
        $professeur = auth()->user();
        $matieres = Matiere::where('professeur_id', $professeur->id)->get();
        $niveaux = $matieres->pluck('niveau_licence')->unique()->values();
        return response()->json($niveaux);
    }

    // API: Récupérer les classes par niveau pour ce professeur
    public function getClassesByNiveau($niveau)
    {
        $professeur = auth()->user();
        
        // Get all matieres of professor for this niveau
        $matieres = Matiere::where('professeur_id', $professeur->id)
            ->where('niveau_licence', $niveau)
            ->get();
        
        // Get unique classe IDs from these matieres (same filiere and niveau)
        $classeIds = collect();
        foreach ($matieres as $matiere) {
            $classes = Classe::where('filiere_id', $matiere->filiere_id)
                ->where('niveau_licence', $niveau)
                ->pluck('id');
            $classeIds = $classeIds->merge($classes);
        }
        $classeIds = $classeIds->unique();
        
        $classes = Classe::whereIn('id', $classeIds)->get();
        return response()->json($classes);
    }

    // API: Récupérer les matières par classe pour ce professeur
    public function getMatieresByClasse($classeId)
    {
        $professeur = auth()->user();
        $classe = Classe::findOrFail($classeId);
        
        $matieres = Matiere::where('professeur_id', $professeur->id)
            ->where('filiere_id', $classe->filiere_id)
            ->where('niveau_licence', $classe->niveau_licence)
            ->get();
        
        return response()->json($matieres);
    }

    // API: Récupérer les notes des étudiants pour une matière et une classe
    public function getNotesByClasseAndMatiere($classeId, $matiereId)
    {
        $professeur = auth()->user();
        
        // SECURITY CHECKS
        $matiere = Matiere::where('id', $matiereId)
            ->where('professeur_id', $professeur->id)
            ->firstOrFail();
        
        $classe = Classe::where('id', $classeId)
            ->where('filiere_id', $matiere->filiere_id)
            ->where('niveau_licence', $matiere->niveau_licence)
            ->firstOrFail();
        
        // Get students in the class with their notes for this matiere
        $etudiants = \App\Models\User::whereHas('role', function($q) {
            $q->where('name', 'etudiant');
        })
        ->where('classe_id', $classeId)
        ->with(['notesAsEtudiant' => function($q) use ($matiereId) {
            $q->where('matiere_id', $matiereId);
        }])
        ->orderBy('name')
        ->get();
        
        return response()->json([
            'classe' => $classe,
            'matiere' => $matiere,
            'etudiants' => $etudiants
        ]);
    }

    // API endpoint: get etudiants and matiere info for a selected assignment (classe + matiere)
    public function getAssignmentData($classeId, $matiereId)
    {
        $professeur = auth()->user();

        // SECURITY CHECK: Ensure professor owns the matiere and classe matches filiere/niveau
        $matiere = Matiere::where('id', $matiereId)
            ->where('professeur_id', $professeur->id)
            ->firstOrFail();
        
        $classe = Classe::where('id', $classeId)
            ->where('filiere_id', $matiere->filiere_id)
            ->where('niveau_licence', $matiere->niveau_licence)
            ->firstOrFail();

        // Get students in this class
        $etudiants = $classe->etudiants()
            ->whereHas('role', function ($query) {
                $query->where('name', 'etudiant');
            })
            ->get(['id', 'name', 'niveau_licence']);

        // Get existing presences for today
        $dateAujourdhui = now()->format('Y-m-d');
        $presencesExistantes = Presence::where('classe_id', $classeId)
            ->where('matiere_id', $matiereId)
            ->where('date', $dateAujourdhui)
            ->pluck('statut', 'etudiant_id');

        return response()->json([
            'classe' => $classe,
            'matiere' => $matiere,
            'etudiants' => $etudiants,
            'presencesExistantes' => $presencesExistantes
        ]);
    }

    public function storeNote(Request $request)
    {
        $professeur = auth()->user();

        $request->validate([
            'assignment_classe_id' => 'required|exists:classes,id',
            'assignment_matiere_id' => 'required|exists:matieres,id',
            'etudiant_id' => 'required|exists:users,id',
            'valeur' => 'required|numeric|min:0|max:20',
            'type' => 'required|in:interrogation,devoir,semestre',
            'semestre' => 'required|integer',
            'commentaire' => 'nullable|string',
        ]);

        // SECURITY CHECK 1: Ensure professor owns the matiere and classe matches filiere/niveau
        $matiere = Matiere::where('id', $request->assignment_matiere_id)
            ->where('professeur_id', $professeur->id)
            ->firstOrFail();
        
        $classe = Classe::where('id', $request->assignment_classe_id)
            ->where('filiere_id', $matiere->filiere_id)
            ->where('niveau_licence', $matiere->niveau_licence)
            ->firstOrFail();

        // SECURITY CHECK 2: Ensure the student is actually in the selected class
        $etudiant = \App\Models\User::findOrFail($request->etudiant_id);
        if ($etudiant->classe_id != $request->assignment_classe_id) {
            abort(403, 'Cet étudiant n\'est pas dans la classe sélectionnée.');
        }

        // SECURITY CHECK 3: Validate semestre matches niveau_licence
        $validSemestres = [
            'L1' => [1, 2],
            'L2' => [3, 4],
            'L3' => [5, 6],
        ];
        if (!in_array($request->semestre, $validSemestres[$classe->niveau_licence] ?? [])) {
            abort(403, 'Semestre invalide pour ce niveau de licence.');
        }

        Note::create([
            'etudiant_id' => $request->etudiant_id,
            'matiere_id' => $request->assignment_matiere_id,
            'professeur_id' => $professeur->id,
            'annee_scolaire_id' => $classe->annee_scolaire_id ?? AnneeScolaire::active()?->id,
            'niveau_licence' => $classe->niveau_licence,
            'semestre' => $request->semestre,
            'valeur' => $request->valeur,
            'type' => $request->type,
            'commentaire' => $request->commentaire,
        ]);

        return redirect()->route('professeur.notes')->with('success', 'Note ajoutée avec succès.');
    }

    public function presences()
    {
        $professeur = auth()->user();
        
        // Récupérer toutes les matières du professeur et les classes correspondantes (même filière et niveau licence)
        $matieres = Matiere::where('professeur_id', $professeur->id)->get();
        $assignments = [];

        foreach ($matieres as $matiere) {
            $classes = Classe::where('filiere_id', $matiere->filiere_id)
                ->where('niveau_licence', $matiere->niveau_licence)
                ->get();
            
            foreach ($classes as $classe) {
                $assignments[] = (object)[
                    'classe_id' => $classe->id,
                    'matiere_id' => $matiere->id,
                    'classe_libelle' => $classe->libelle,
                    'classe_niveau' => $classe->niveau_licence,
                    'matiere_libelle' => $matiere->libelle,
                ];
            }
        }
        
        // Récupérer l'historique des présences du professeur
        $historique = Presence::where('professeur_id', $professeur->id)
            ->with('etudiant', 'classe', 'matiere')
            ->latest('date')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('professeur.presences', compact('assignments', 'historique'));
    }

    // API endpoint: get matieres for a selected classe
    public function getMatieresForClasse(Classe $classe)
    {
        $professeur = auth()->user();
        $matieres = Matiere::where('professeur_id', $professeur->id)
            ->where('filiere_id', $classe->filiere_id)
            ->where('niveau_licence', $classe->niveau_licence)
            ->get();

        return response()->json($matieres);
    }

    // API endpoint: get etudiants for a selected classe
    public function getEtudiantsForClasse(Classe $classe)
    {
        $etudiants = $classe->etudiants()->whereHas('role', function ($query) {
            $query->where('name', 'etudiant');
        })->get();

        return response()->json($etudiants);
    }

    // API endpoint for presences page: get matieres for classe
    public function getMatieresForClassePresence(Classe $classe)
    {
        return $this->getMatieresForClasse($classe);
    }

    public function storePresence(Request $request)
    {
        $professeur = auth()->user();

        $request->validate([
            'assignment_classe_id' => 'required|exists:classes,id',
            'assignment_matiere_id' => 'required|exists:matieres,id',
            'presences' => 'required|array',
        ]);

        // SECURITY CHECK 1: Ensure professor owns the matiere and classe matches filiere/niveau
        $matiere = Matiere::where('id', $request->assignment_matiere_id)
            ->where('professeur_id', $professeur->id)
            ->firstOrFail();
        
        $classe = Classe::where('id', $request->assignment_classe_id)
            ->where('filiere_id', $matiere->filiere_id)
            ->where('niveau_licence', $matiere->niveau_licence)
            ->firstOrFail();

        $dateAujourdhui = now()->format('Y-m-d');

        foreach ($request->presences as $etudiantId => $statut) {
            // Ensure etudiant is in the selected class
            $etudiant = \App\Models\User::findOrFail($etudiantId);
            if ($etudiant->classe_id != $request->assignment_classe_id) {
                continue; // skip invalid etudiants
            }

            Presence::updateOrInsert(
                [
                    'classe_id' => $request->assignment_classe_id,
                    'matiere_id' => $request->assignment_matiere_id,
                    'date' => $dateAujourdhui,
                    'etudiant_id' => $etudiantId,
                ],
                [
                    'professeur_id' => $professeur->id,
                    'statut' => $statut,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        return redirect()->route('professeur.presences')->with('success', 'Présences enregistrées avec succès.');
    }

    public function emploiDuTemps()
    {
        $professeur = auth()->user();
        
        $emplois = EmploiDuTemps::where('professeur_id', $professeur->id)
            ->with(['classe', 'matiere'])
            ->get();
        
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $emploisParJour = [];
        
        foreach ($jours as $jour) {
            $emploisParJour[$jour] = $emplois->where('jour', $jour)->sortBy('heure_debut');
        }
        
        return view('professeur.emploi-du-temps', compact('emploisParJour', 'jours'));
    }
}
