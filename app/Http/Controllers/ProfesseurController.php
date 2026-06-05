<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Classe;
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
        $classes = $professeur->classesAsProfesseur()->get();
        $matieres = $professeur->matieresAsProfesseur()->get();
        $annonces = Annonce::latest()->get();

        return view('professeur.dashboard', compact('classes', 'matieres', 'annonces'));
    }

    public function notes()
    {
        $professeur = auth()->user();
        
        // Récupérer toutes les affectations classe-matière du professeur
        $assignments = DB::table('classe_matieres')
            ->where('classe_matieres.professeur_id', $professeur->id)
            ->join('classes', 'classe_matieres.classe_id', '=', 'classes.id')
            ->join('matieres', 'classe_matieres.matiere_id', '=', 'matieres.id')
            ->select(
                'classe_matieres.*',
                'classes.libelle as classe_libelle',
                'classes.niveau_licence as classe_niveau',
                'matieres.libelle as matiere_libelle',
                'matieres.id as matiere_id',
                'classes.id as classe_id'
            )
            ->get();

        return view('professeur.notes', compact('assignments'));
    }

    // API endpoint: get etudiants and matiere info for a selected assignment (classe + matiere)
    public function getAssignmentData($classeId, $matiereId)
    {
        $professeur = auth()->user();

        // SECURITY CHECK: Ensure professor is assigned to this classe + matiere
        $hasAssignment = DB::table('classe_matieres')
            ->where('classe_matieres.professeur_id', $professeur->id)
            ->where('classe_id', $classeId)
            ->where('matiere_id', $matiereId)
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Accès refusé.');
        }

        // Get classe and matiere info
        $classe = Classe::findOrFail($classeId);
        $matiere = Matiere::findOrFail($matiereId);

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
            'commentaire' => 'nullable|string',
        ]);

        // SECURITY CHECK 1: Ensure professor is assigned to this classe + matiere combination
        $hasAssignment = DB::table('classe_matieres')
            ->where('classe_matieres.professeur_id', $professeur->id)
            ->where('classe_id', $request->assignment_classe_id)
            ->where('matiere_id', $request->assignment_matiere_id)
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Vous n\'êtes pas autorisé à ajouter une note pour cette combinaison classe/matière.');
        }

        // SECURITY CHECK 2: Ensure the student is actually in the selected class
        $etudiant = \App\Models\User::findOrFail($request->etudiant_id);
        if ($etudiant->classe_id != $request->assignment_classe_id) {
            abort(403, 'Cet étudiant n\'est pas dans la classe sélectionnée.');
        }

        // Get classe and matiere to auto-fill niveau_licence
        $classe = Classe::findOrFail($request->assignment_classe_id);
        $matiere = Matiere::findOrFail($request->assignment_matiere_id);

        Note::create([
            'etudiant_id' => $request->etudiant_id,
            'matiere_id' => $request->assignment_matiere_id,
            'professeur_id' => $professeur->id,
            'niveau_licence' => $classe->niveau_licence,
            'valeur' => $request->valeur,
            'type' => $request->type,
            'commentaire' => $request->commentaire,
        ]);

        return redirect()->route('professeur.notes')->with('success', 'Note ajoutée avec succès.');
    }

    public function presences()
    {
        $professeur = auth()->user();
        
        // Récupérer toutes les affectations classe-matière du professeur
        $assignments = DB::table('classe_matieres')
            ->where('classe_matieres.professeur_id', $professeur->id)
            ->join('classes', 'classe_matieres.classe_id', '=', 'classes.id')
            ->join('matieres', 'classe_matieres.matiere_id', '=', 'matieres.id')
            ->select(
                'classe_matieres.*',
                'classes.libelle as classe_libelle',
                'classes.niveau_licence as classe_niveau',
                'matieres.libelle as matiere_libelle',
                'matieres.id as matiere_id',
                'classes.id as classe_id'
            )
            ->get();
        
        // Récupérer l'historique des présences du professeur
        $historique = Presence::where('professeur_id', $professeur->id)
            ->with('etudiant', 'classe', 'matiere')
            ->latest('date')
            ->take(50)
            ->get();

        return view('professeur.presences', compact('assignments', 'historique'));
    }

    // API endpoint: get matieres for a selected classe
    public function getMatieresForClasse(Classe $classe)
    {
        $professeur = auth()->user();
        $matieres = Matiere::whereHas('classes', function ($query) use ($classe, $professeur) {
            $query->where('classes.id', $classe->id)
                  ->where('classe_matieres.professeur_id', $professeur->id);
        })->get();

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

        // SECURITY CHECK 1: Ensure professor is assigned to classe + matiere
        $hasAssignment = DB::table('classe_matieres')
            ->where('classe_matieres.professeur_id', $professeur->id)
            ->where('classe_id', $request->assignment_classe_id)
            ->where('matiere_id', $request->assignment_matiere_id)
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Vous n\'êtes pas autorisé à enregistrer des présences pour cette combinaison classe/matière.');
        }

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
}
