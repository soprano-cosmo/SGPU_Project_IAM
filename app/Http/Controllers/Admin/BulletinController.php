<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\SemestreCloture;
use App\Models\User;
use App\Services\BulletinService;
use Illuminate\Http\Request;
use RuntimeException;

class BulletinController extends Controller
{
    public function __construct(private BulletinService $bulletinService) {}

    public function index(Request $request)
    {
        $anneeScolaire = AnneeScolaire::where('actif', true)->first();
        $classes = Classe::with('filiere')
            ->when($anneeScolaire, fn ($q) => $q->where('annee_scolaire_id', $anneeScolaire->id))
            ->orderBy('niveau_licence')
            ->orderBy('libelle')
            ->get();

        $classeId = $request->integer('classe_id') ?: null;
        $semestre = $request->integer('semestre') ?: null;

        $classe = $classeId ? Classe::with('filiere')->findOrFail($classeId) : null;
        $availableSemestres = $classe
            ? SemestreCloture::semestresPourNiveau($classe->niveau_licence)
            : [];

        $isSemestreCloture = false;
        $bulletinsPublies = 0;
        $etudiants = collect();

        if ($anneeScolaire && $classe && $semestre) {
            if (!in_array($semestre, $availableSemestres, true)) {
                return redirect()
                    ->route('admin.bulletins.index', ['classe_id' => $classe->id])
                    ->with('error', "Semestre invalide pour {$classe->niveau_licence}.");
            }

            $isSemestreCloture = SemestreCloture::estCloture($anneeScolaire->id, $semestre);

            $etudiants = User::query()
                ->whereHas('role', fn ($q) => $q->where('name', 'etudiant'))
                ->where('classe_id', $classe->id)
                ->with(['bulletins' => function ($q) use ($semestre, $classe, $anneeScolaire) {
                    $q->where('semestre', $semestre)
                        ->where('niveau_licence', $classe->niveau_licence)
                        ->where('annee_scolaire_id', $anneeScolaire->id);
                }])
                ->orderBy('name')
                ->get();

            $bulletinsPublies = $etudiants->filter(
                fn (User $e) => optional($e->bulletins->first())->est_publie
            )->count();
        }

        $clotures = $anneeScolaire
            ? SemestreCloture::where('annee_scolaire_id', $anneeScolaire->id)->pluck('semestre')->all()
            : [];

        $overview = $classes->map(function (Classe $c) use ($anneeScolaire, $clotures) {
            $semestres = SemestreCloture::semestresPourNiveau($c->niveau_licence);

            return [
                'classe' => $c,
                'semestres' => collect($semestres)->map(function (int $s) use ($c, $anneeScolaire, $clotures) {
                    $count = 0;
                    if ($anneeScolaire) {
                        $count = Bulletin::query()
                            ->where('classe_id', $c->id)
                            ->where('semestre', $s)
                            ->where('annee_scolaire_id', $anneeScolaire->id)
                            ->where('est_publie', true)
                            ->count();
                    }

                    return [
                        'semestre' => $s,
                        'cloture' => in_array($s, $clotures, true),
                        'bulletins_publies' => $count,
                    ];
                }),
            ];
        });

        return view('admin.bulletins.index', compact(
            'anneeScolaire',
            'classes',
            'classe',
            'semestre',
            'availableSemestres',
            'isSemestreCloture',
            'etudiants',
            'bulletinsPublies',
            'overview',
            'clotures'
        ));
    }

    public function generer(Request $request)
    {
        $validated = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'semestre' => 'required|integer|in:1,2,3,4,5,6',
        ]);

        $classe = Classe::findOrFail($validated['classe_id']);

        try {
            $bulletins = $this->bulletinService->genererEtPublierClasse(
                $classe,
                (int) $validated['semestre'],
                $request->user()
            );

            return redirect()
                ->route('admin.bulletins.index', [
                    'classe_id' => $classe->id,
                    'semestre' => $validated['semestre'],
                ])
                ->with(
                    'success',
                    "{$bulletins->count()} bulletin(s) généré(s) et publié(s) pour {$classe->libelle} — Semestre {$validated['semestre']}."
                );
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.bulletins.index', [
                    'classe_id' => $classe->id,
                    'semestre' => $validated['semestre'],
                ])
                ->with('error', $e->getMessage());
        }
    }

    public function show(Bulletin $bulletin)
    {
        $bulletin->load(['etudiant', 'classe.filiere', 'anneeScolaire', 'genererPar']);

        $lignes = $this->bulletinService->lignesPourBulletin($bulletin);
        $identite = $this->bulletinService->parseNomPrenom($bulletin->etudiant->name ?? '');

        return view('admin.bulletins.show', compact('bulletin', 'lignes', 'identite'));
    }

    public function updateAppreciation(Request $request, Bulletin $bulletin)
    {
        $validated = $request->validate([
            'appreciation' => 'nullable|string|max:2000',
        ]);

        $bulletin->update([
            'appreciation' => $validated['appreciation'] ?? null,
        ]);

        return redirect()
            ->route('admin.bulletins.show', $bulletin)
            ->with('success', 'Appréciation enregistrée.');
    }
}
