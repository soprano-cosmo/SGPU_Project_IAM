<?php

namespace App\Http\Controllers;

use App\Models\CourseMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CourseMaterialController extends Controller
{
    // Professor: Show form to create course material
    public function create()
    {
        $professeur = auth()->user();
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
            'file' => 'required_if:type,file|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,mp4,avi,mov|max:20480',
            'link_url' => 'required_if:type,link|url|max:255',
        ]);

        // Security check: Ensure professor is assigned to this class/subject
        $hasAssignment = DB::table('classe_matieres')
            ->where('classe_matieres.professeur_id', $professeur->id)
            ->where('classe_id', $request->assignment_classe_id)
            ->where('matiere_id', $request->assignment_matiere_id)
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Vous n\'êtes pas autorisé à ajouter un support pour cette combinaison classe/matière.');
        }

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
        if (!$etudiant->classe_id) {
            return view('etudiant.course-materials.index', ['courseMaterials' => collect()]);
        }

        $courseMaterials = CourseMaterial::where('class_id', $etudiant->classe_id)
            ->with('classe', 'subject', 'professor')
            ->latest()
            ->get();

        return view('etudiant.course-materials.index', compact('courseMaterials'));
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
