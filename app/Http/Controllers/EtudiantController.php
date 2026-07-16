<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\AnneeScolaire;
use App\Models\Bulletin;
use App\Models\EmploiDuTemps;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\Presence;
use App\Services\BulletinService;

class EtudiantController extends Controller
{
    public function __construct(private BulletinService $bulletinService) {}

    public function dashboard()
    {
        $etudiant = auth()->user();
        $annonces = Annonce::latest()->get();
        return view('etudiant.dashboard', compact('annonces'));
    }

    public function notes()
    {
        $etudiant = auth()->user();

        // Uniquement les matières enseignées dans la classe de l'étudiant (année active)
        $anneeId = AnneeScolaire::active()?->id;
        $notes = Note::where('etudiant_id', $etudiant->id)
            ->when($anneeId, fn ($q) => $q->where(function ($q) use ($anneeId) {
                $q->where('annee_scolaire_id', $anneeId)->orWhereNull('annee_scolaire_id');
            }))
            ->whereHas('matiere', function ($query) use ($etudiant) {
                if ($etudiant->classe) {
                    $query->where('filiere_id', $etudiant->classe->filiere_id)
                          ->where('niveau_licence', $etudiant->classe->niveau_licence);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->with('matiere', 'professeur')
            ->get();

        $moyenneParMatiere = [];
        foreach ($notes->groupBy('matiere_id') as $matiereId => $matiereNotes) {
            $matiere = $matiereNotes->first()->matiere;
            $total = 0;
            foreach ($matiereNotes as $note) {
                $total += $note->valeur;
            }
            $moyenne = $total / count($matiereNotes);
            $moyenneParMatiere[] = [
                'matiere' => $matiere,
                'moyenne' => $moyenne,
            ];
        }

        return view('etudiant.notes', compact('notes', 'moyenneParMatiere'));
    }

    public function emploiDuTemps()
    {
        $etudiant = auth()->user();
        $classe = $etudiant->classe;
        if (!$classe) {
            return view('etudiant.emploi-du-temps', ['emplois' => collect()]);
        }

        $emplois = EmploiDuTemps::where('classe_id', $classe->id)->with('matiere', 'professeur')->get();
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $emploisParJour = [];
        foreach ($jours as $jour) {
            $emploisParJour[$jour] = $emplois->where('jour', $jour)->sortBy('heure_debut');
        }

        return view('etudiant.emploi-du-temps', compact('emploisParJour', 'jours'));
    }

    public function presences()
    {
        $etudiant = auth()->user();
        $presences = Presence::where('etudiant_id', $etudiant->id)->with('classe', 'matiere', 'professeur')->latest()->get();
        return view('etudiant.presences', compact('presences'));
    }

    public function bulletins()
    {
        $etudiant = auth()->user();

        $bulletins = Bulletin::query()
            ->where('etudiant_id', $etudiant->id)
            ->where('est_publie', true)
            ->with(['classe', 'anneeScolaire'])
            ->orderBy('niveau_licence')
            ->orderBy('semestre')
            ->get();

        return view('etudiant.bulletins', compact('bulletins'));
    }

    public function bulletinShow(Bulletin $bulletin)
    {
        $etudiant = auth()->user();

        // Accès strictement limité au propriétaire + bulletin publié
        if ((int) $bulletin->etudiant_id !== (int) $etudiant->id || !$bulletin->est_publie) {
            abort(403, 'Accès non autorisé à ce bulletin.');
        }

        $bulletin->load(['etudiant', 'classe.filiere', 'anneeScolaire']);
        $lignes = $this->bulletinService->lignesPourBulletin($bulletin);
        $identite = $this->bulletinService->parseNomPrenom($etudiant->name);

        return view('etudiant.bulletin-show', compact('bulletin', 'lignes', 'identite'));
    }

    public function historique(\Illuminate\Http\Request $request)
    {
        $etudiant = auth()->user();

        $anneesIds = Inscription::where('etudiant_id', $etudiant->id)
            ->pluck('annee_scolaire_id')
            ->merge(
                Bulletin::where('etudiant_id', $etudiant->id)->pluck('annee_scolaire_id')
            )
            ->merge(
                Note::where('etudiant_id', $etudiant->id)->pluck('annee_scolaire_id')
            )
            ->filter()
            ->unique();

        $annees = AnneeScolaire::whereIn('id', $anneesIds)
            ->orderByDesc('date_debut')
            ->get();

        if ($annees->isEmpty() && AnneeScolaire::active()) {
            $annees = collect([AnneeScolaire::active()]);
        }

        $anneeId = $request->integer('annee_id') ?: $annees->first()?->id;
        $annee = $anneeId ? $annees->firstWhere('id', $anneeId) ?? AnneeScolaire::find($anneeId) : null;

        $inscription = null;
        $bulletins = collect();
        $notes = collect();

        if ($annee) {
            $inscription = Inscription::with('classe.filiere')
                ->where('etudiant_id', $etudiant->id)
                ->where('annee_scolaire_id', $annee->id)
                ->first();

            $bulletins = Bulletin::query()
                ->where('etudiant_id', $etudiant->id)
                ->where('annee_scolaire_id', $annee->id)
                ->where('est_publie', true)
                ->orderBy('semestre')
                ->get();

            $notes = Note::query()
                ->where('etudiant_id', $etudiant->id)
                ->where('annee_scolaire_id', $annee->id)
                ->whereHas('matiere', function ($query) use ($etudiant, $inscription) {
                    $classe = $inscription?->classe ?? $etudiant->classe;
                    if ($classe) {
                        $query->where('filiere_id', $classe->filiere_id)
                              ->where('niveau_licence', $inscription?->niveau_licence ?? $classe->niveau_licence);
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                })
                ->with('matiere')
                ->orderBy('semestre')
                ->get();
        }

        return view('etudiant.historique', compact(
            'annees',
            'annee',
            'inscription',
            'bulletins',
            'notes'
        ));
    }
}
