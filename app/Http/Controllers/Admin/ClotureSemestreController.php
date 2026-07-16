<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ClotureSemestreService;
use Illuminate\Http\Request;
use RuntimeException;

class ClotureSemestreController extends Controller
{
    public function __construct(private ClotureSemestreService $clotureService) {}

    public function index()
    {
        try {
            $anneeScolaire = $this->clotureService->anneeActive();
            $statuts = $this->clotureService->statutClotures($anneeScolaire);
        } catch (RuntimeException $e) {
            return view('admin.cloture-semestre.index', [
                'anneeScolaire' => null,
                'statuts' => [],
                'errorMessage' => $e->getMessage(),
            ]);
        }

        return view('admin.cloture-semestre.index', compact('anneeScolaire', 'statuts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'semestre' => 'required|integer|in:1,2,3,4,5,6',
        ]);

        try {
            $cloture = $this->clotureService->cloturer(
                (int) $validated['semestre'],
                $request->user()
            );

            return redirect()
                ->route('admin.cloture-semestre.index')
                ->with(
                    'success',
                    "Semestre {$cloture->semestre} ({$cloture->niveau_licence}) clôturé avec succès. "
                    ."{$cloture->lignes_calculees} ligne(s) de notes calculée(s)."
                );
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.cloture-semestre.index')
                ->with('error', $e->getMessage());
        }
    }
}
