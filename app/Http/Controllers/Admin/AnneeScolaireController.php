<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use App\Models\Bulletin;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\User;
use App\Services\AnneeScolaireService;
use App\Services\TransitionAnneeService;
use App\Services\TransitionBloqueeException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AnneeScolaireController extends Controller
{
    public function __construct(
        private AnneeScolaireService $anneeService,
        private TransitionAnneeService $transitionService
    ) {}

    public function index()
    {
        $anneesScolaires = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeActive = AnneeScolaire::active();

        $preflight = $anneeActive
            ? $this->transitionService->verifierPreconditions($anneeActive)
            : null;

        return view('admin.annees-scolaires.index', compact(
            'anneesScolaires',
            'anneeActive',
            'preflight'
        ));
    }

    public function create()
    {
        $anneeActive = AnneeScolaire::active();
        $preflight = $anneeActive
            ? $this->transitionService->verifierPreconditions($anneeActive)
            : ['ok' => true, 'manquants' => collect(), 'total' => 0, 'prets' => 0, 'message' => 'Première année possible.'];

        return view('admin.annees-scolaires.create', compact('anneeActive', 'preflight'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'libelle' => ['required', 'string', 'max:255', 'regex:/^\d{4}-\d{4}$/'],
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'activer' => 'nullable|boolean',
        ]);

        $activer = $request->boolean('activer');

        try {
            $result = $this->anneeService->creer($validated, $activer, $request->user());
        } catch (TransitionBloqueeException $e) {
            return redirect()
                ->route('admin.annees-scolaires.create')
                ->withInput()
                ->with('error', $e->getMessage())
                ->with('manquants', $e->manquants);
        } catch (ValidationException $e) {
            throw $e;
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.annees-scolaires.create')
                ->withInput()
                ->with('error', $e->getMessage());
        }

        $message = "Année scolaire {$result['annee']->libelle} créée.";
        if ($result['transition']) {
            $r = $result['transition']['rapport'];
            $message .= " Transition effectuée : {$r['promus']} promu(s), {$r['redoublants']} redoublant(s), {$r['diplomes']} diplômé(s).";
        }

        return redirect()
            ->route('admin.annees-scolaires')
            ->with('success', $message)
            ->with('rapport_transition', $result['transition']['rapport'] ?? null);
    }

    public function edit(AnneeScolaire $anneeScolaire)
    {
        return view('admin.annees-scolaires.edit', compact('anneeScolaire'));
    }

    public function update(Request $request, AnneeScolaire $anneeScolaire)
    {
        $validated = $request->validate([
            'libelle' => ['required', 'string', 'max:255', 'regex:/^\d{4}-\d{4}$/'],
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        $this->anneeService->mettreAJour($anneeScolaire, $validated);

        return redirect()
            ->route('admin.annees-scolaires')
            ->with('success', 'Année scolaire mise à jour.');
    }

    public function destroy(AnneeScolaire $anneeScolaire)
    {
        try {
            $this->anneeService->supprimer($anneeScolaire);
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.annees-scolaires')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.annees-scolaires')
            ->with('success', 'Année scolaire supprimée.');
    }

    /**
     * Prévisualisation des préconditions avant activation.
     */
    public function preflight(AnneeScolaire $anneeScolaire)
    {
        $anneeActive = AnneeScolaire::active();
        $preflight = $this->transitionService->verifierPreconditions($anneeActive);

        return view('admin.annees-scolaires.preflight', compact(
            'anneeScolaire',
            'anneeActive',
            'preflight'
        ));
    }

    /**
     * Active une année existante (avec transition si une année source est active).
     */
    public function activer(Request $request, AnneeScolaire $anneeScolaire)
    {
        try {
            $result = $this->transitionService->activerAvecTransition($anneeScolaire, $request->user());
        } catch (TransitionBloqueeException $e) {
            return redirect()
                ->route('admin.annees-scolaires.preflight', $anneeScolaire)
                ->with('error', $e->getMessage())
                ->with('manquants', $e->manquants);
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.annees-scolaires')
                ->with('error', $e->getMessage());
        }

        $r = $result['rapport'];
        $message = "Année {$result['annee']->libelle} activée.";
        if (($r['mode'] ?? '') === 'transition') {
            $message .= " Passage : {$r['promus']} promu(s), {$r['redoublants']} redoublant(s), {$r['diplomes']} diplômé(s).";
        }

        return redirect()
            ->route('admin.annees-scolaires')
            ->with('success', $message)
            ->with('rapport_transition', $r);
    }

    /**
     * Consultation archives d'une année.
     */
    public function archives(Request $request)
    {
        $annees = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId = $request->integer('annee_id') ?: AnneeScolaire::active()?->id;
        $annee = $anneeId ? AnneeScolaire::find($anneeId) : null;

        $inscriptions = collect();
        $bulletins = collect();
        $stats = null;

        if ($annee) {
            $inscriptions = Inscription::with(['etudiant', 'classe.filiere'])
                ->where('annee_scolaire_id', $annee->id)
                ->orderBy('niveau_licence')
                ->get()
                ->groupBy('niveau_licence');

            $bulletins = Bulletin::with(['etudiant', 'classe'])
                ->where('annee_scolaire_id', $annee->id)
                ->where('est_publie', true)
                ->orderBy('semestre')
                ->get();

            $stats = [
                'etudiants' => Inscription::where('annee_scolaire_id', $annee->id)->count(),
                'bulletins' => $bulletins->count(),
                'notes' => Note::where('annee_scolaire_id', $annee->id)->count(),
                'classes' => $annee->classes()->count(),
                'promus' => Inscription::where('annee_scolaire_id', $annee->id)->where('decision', Inscription::DECISION_PASSAGE)->count(),
                'redoublants' => Inscription::where('annee_scolaire_id', $annee->id)->where('decision', Inscription::DECISION_REDOUBLEMENT)->count(),
                'diplomes' => Inscription::where('annee_scolaire_id', $annee->id)->where('decision', Inscription::DECISION_DIPLOME)->count(),
            ];
        }

        return view('admin.annees-scolaires.archives', compact(
            'annees',
            'annee',
            'inscriptions',
            'bulletins',
            'stats'
        ));
    }
}
