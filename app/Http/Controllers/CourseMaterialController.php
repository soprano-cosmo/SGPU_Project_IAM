<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\CourseMaterial;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseMaterialController extends Controller
{
    // Professor: Show form to create course material
    public function create()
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

        return view('professeur.course-materials.create', compact('assignments'));
    }

    // Professor: Store course material
    public function store(Request $request)
    {
        $professeur = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'comment' => 'nullable|string',
            'type' => 'required|in:file,link',
            'assignment_classe_id' => 'required|exists:classes,id',
            'assignment_matiere_id' => 'required|exists:matieres,id',
            'file' => [
                'required_if:type,file',
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,mp4,avi,mov',
                'max:20480',
            ],
            'link_url' => [
                'required_if:type,link',
                'nullable',
                'url',
                'max:255',
            ],
        ]);

        // Security check: Ensure professor owns the matiere and classe matches filiere/niveau
        $matiere = Matiere::where('id', $request->assignment_matiere_id)
            ->where('professeur_id', $professeur->id)
            ->firstOrFail();
        
        $classe = Classe::where('id', $request->assignment_classe_id)
            ->where('filiere_id', $matiere->filiere_id)
            ->where('niveau_licence', $matiere->niveau_licence)
            ->firstOrFail();

        $courseMaterialData = [
            'title' => $request->title,
            'comment' => $request->comment,
            'type' => $request->type,
            'professor_id' => $professeur->id,
            'class_id' => $request->assignment_classe_id,
            'subject_id' => $request->assignment_matiere_id,
        ];

        if ($request->type === 'file') {
            $filePath = $request->file('file')->store('course-materials', 'public');
            $courseMaterialData['file_path'] = $filePath;
        } else {
            $courseMaterialData['link_url'] = $request->link_url;
        }

        CourseMaterial::create($courseMaterialData);

        return redirect()->route('professeur.course-materials.index')->with('success', 'Support de cours ajouté avec succès !');
    }

    // Professor: Show their course materials
    public function professorIndex()
    {
        $professeur = auth()->user();
        $courseMaterials = CourseMaterial::where('professor_id', $professeur->id)
            ->with('classe', 'subject')
            ->latest()
            ->get();

        return view('professeur.course-materials.index', compact('courseMaterials'));
    }

    // Student: Show their course materials
    public function studentIndex()
    {
        $etudiant = auth()->user();
        if ($etudiant->classe_id) {
            $courseMaterials = CourseMaterial::where('class_id', $etudiant->classe_id)
                ->with('classe', 'subject', 'professor')
                ->latest()
                ->get();
        } else {
            $courseMaterials = collect();
        }

        return view('etudiant.course-materials.index', compact('courseMaterials'));
    }

    // Show edit form for course material
    public function edit(CourseMaterial $courseMaterial)
    {
        $professeur = auth()->user();

        // Security check: Only owner or admin can edit
        if ($professeur->id !== $courseMaterial->professor_id && !$professeur->isAdmin()) {
            abort(403, 'Accès refusé.');
        }

        // Get assignments for the dropdown (same as create)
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

        return view('professeur.course-materials.edit', compact('courseMaterial', 'assignments'));
    }

    // Update course material in database
    public function update(Request $request, CourseMaterial $courseMaterial)
    {
        $professeur = auth()->user();

        // Security check: Only owner or admin can update
        if ($professeur->id !== $courseMaterial->professor_id && !$professeur->isAdmin()) {
            abort(403, 'Accès refusé.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'comment' => 'nullable|string',
            'type' => 'required|in:file,link',
            'assignment_classe_id' => 'required|exists:classes,id',
            'assignment_matiere_id' => 'required|exists:matieres,id',
            'file' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,mp4,avi,mov',
                'max:20480',
            ],
            'link_url' => [
                'nullable',
                'url',
                'max:255',
            ],
        ]);

        // Security check: Ensure professor owns the matiere and classe matches
        $matiere = Matiere::where('id', $request->assignment_matiere_id)
            ->where(function ($q) use ($professeur) {
                $q->where('professeur_id', $professeur->id);
            })
            ->firstOrFail();

        $classe = Classe::where('id', $request->assignment_classe_id)
            ->where('filiere_id', $matiere->filiere_id)
            ->where('niveau_licence', $matiere->niveau_licence)
            ->firstOrFail();

        $courseMaterialData = [
            'title' => $request->title,
            'comment' => $request->comment,
            'type' => $request->type,
            'class_id' => $request->assignment_classe_id,
            'subject_id' => $request->assignment_matiere_id,
        ];

        if ($request->type === 'file' && $request->hasFile('file')) {
            // Delete old file if exists
            if ($courseMaterial->file_path) {
                Storage::disk('public')->delete($courseMaterial->file_path);
            }
            // Store new file
            $filePath = $request->file('file')->store('course-materials', 'public');
            $courseMaterialData['file_path'] = $filePath;
            $courseMaterialData['link_url'] = null;
        } elseif ($request->type === 'link') {
            // Delete old file if was file type before
            if ($courseMaterial->file_path) {
                Storage::disk('public')->delete($courseMaterial->file_path);
                $courseMaterialData['file_path'] = null;
            }
            $courseMaterialData['link_url'] = $request->link_url;
        }

        $courseMaterial->update($courseMaterialData);

        return redirect()->route('professeur.course-materials.index')->with('success', 'Support de cours mis à jour avec succès !');
    }

    // Delete course material
    public function destroy(CourseMaterial $courseMaterial)
    {
        $professeur = auth()->user();

        // Security check: Only owner or admin can delete
        if ($professeur->id !== $courseMaterial->professor_id && !$professeur->isAdmin()) {
            abort(403, 'Accès refusé.');
        }

        // Delete file from storage if exists
        if ($courseMaterial->file_path) {
            Storage::disk('public')->delete($courseMaterial->file_path);
        }

        $courseMaterial->delete();

        return redirect()->route('professeur.course-materials.index')->with('success', 'Support de cours supprimé avec succès !');
    }

    // Download file (with security check)
    public function download(CourseMaterial $courseMaterial)
    {
        $user = auth()->user();

        // Check if user is admin, the professor who uploaded it, or a student in the correct class
        if (
            !$user->isAdmin() &&
            $user->id !== $courseMaterial->professor_id &&
            ($user->isEtudiant() && $user->classe_id !== $courseMaterial->class_id)
        ) {
            abort(403, 'Accès refusé.');
        }

        if ($courseMaterial->type !== 'file' || !$courseMaterial->file_path) {
            abort(404);
        }

        return Storage::disk('public')->download($courseMaterial->file_path, $courseMaterial->title . '.' . pathinfo($courseMaterial->file_path, PATHINFO_EXTENSION));
    }
}
