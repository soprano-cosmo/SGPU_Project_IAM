<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\EmploiDuTemps;
use App\Models\Note;
use App\Models\Presence;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function dashboard()
    {
        $etudiant = auth()->user();
        $annonces = Annonce::latest()->get();
        return view('etudiant.dashboard', compact('annonces'));
    }

    public function notes()
    {
        $etudiant = auth()->user();
        $notes = Note::where('etudiant_id', $etudiant->id)->with('matiere', 'professeur')->get();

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
}
