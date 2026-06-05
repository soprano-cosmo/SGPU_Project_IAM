<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseMaterialController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/password/set/{user}', [AuthController::class, 'setPassword'])->name('password.set');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    Route::get('/filieres', [AdminController::class, 'filieres'])->name('filieres');
    Route::get('/filieres/create', [AdminController::class, 'createFiliere'])->name('filieres.create');
    Route::post('/filieres', [AdminController::class, 'storeFiliere'])->name('filieres.store');
    Route::get('/filieres/{filiere}/edit', [AdminController::class, 'editFiliere'])->name('filieres.edit');
    Route::put('/filieres/{filiere}', [AdminController::class, 'updateFiliere'])->name('filieres.update');
    Route::delete('/filieres/{filiere}', [AdminController::class, 'destroyFiliere'])->name('filieres.destroy');

    Route::get('/classes', [AdminController::class, 'classes'])->name('classes');
    Route::get('/classes/create', [AdminController::class, 'createClasse'])->name('classes.create');
    Route::post('/classes', [AdminController::class, 'storeClasse'])->name('classes.store');
    Route::get('/classes/{classe}/edit', [AdminController::class, 'editClasse'])->name('classes.edit');
    Route::put('/classes/{classe}', [AdminController::class, 'updateClasse'])->name('classes.update');
    Route::delete('/classes/{classe}', [AdminController::class, 'destroyClasse'])->name('classes.destroy');

    Route::get('/matieres', [AdminController::class, 'matieres'])->name('matieres');
    Route::get('/matieres/create', [AdminController::class, 'createMatiere'])->name('matieres.create');
    Route::post('/matieres', [AdminController::class, 'storeMatiere'])->name('matieres.store');
    Route::get('/matieres/{matiere}/edit', [AdminController::class, 'editMatiere'])->name('matieres.edit');
    Route::put('/matieres/{matiere}', [AdminController::class, 'updateMatiere'])->name('matieres.update');
    Route::delete('/matieres/{matiere}', [AdminController::class, 'destroyMatiere'])->name('matieres.destroy');

    Route::get('/annonces', [AdminController::class, 'annonces'])->name('annonces');
    Route::get('/annonces/create', [AdminController::class, 'createAnnonce'])->name('annonces.create');
    Route::post('/annonces', [AdminController::class, 'storeAnnonce'])->name('annonces.store');
    Route::get('/annonces/{annonce}/edit', [AdminController::class, 'editAnnonce'])->name('annonces.edit');
    Route::put('/annonces/{annonce}', [AdminController::class, 'updateAnnonce'])->name('annonces.update');
    Route::delete('/annonces/{annonce}', [AdminController::class, 'destroyAnnonce'])->name('annonces.destroy');

    Route::get('/emplois-du-temps', [AdminController::class, 'emploisDuTemps'])->name('emplois-du-temps');
        Route::post('/emplois-du-temps', [AdminController::class, 'storeEmploiDuTemps'])->name('emplois-du-temps.store');
        Route::delete('/emplois-du-temps/{emploiDuTemps}', [AdminController::class, 'destroyEmploiDuTemps'])->name('emplois-du-temps.destroy');
        Route::get('/classe/{classe}/matieres', [AdminController::class, 'getClasseMatieres'])->name('classe.matieres');
        Route::get('/classe/{classe}/emploi-du-temps', [AdminController::class, 'getClasseEmploiDuTemps'])->name('classe.emploi-du-temps');

    Route::get('/affecter-matieres', [AdminController::class, 'affecterMatieres'])->name('affecter-matieres');
    Route::post('/affecter-matieres', [AdminController::class, 'storeAffectationMatiere'])->name('affecter-matieres.store');

    Route::get('/notes-etudiants', [AdminController::class, 'notesEtudiants'])->name('notes-etudiants');

    Route::get('/annees-scolaires', [AdminController::class, 'anneeScolaires'])->name('annees-scolaires');
    Route::get('/annees-scolaires/create', [AdminController::class, 'createAnneeScolaire'])->name('annees-scolaires.create');
    Route::post('/annees-scolaires', [AdminController::class, 'storeAnneeScolaire'])->name('annees-scolaires.store');
    Route::get('/annees-scolaires/{anneeScolaire}/edit', [AdminController::class, 'editAnneeScolaire'])->name('annees-scolaires.edit');
    Route::put('/annees-scolaires/{anneeScolaire}', [AdminController::class, 'updateAnneeScolaire'])->name('annees-scolaires.update');
    Route::delete('/annees-scolaires/{anneeScolaire}', [AdminController::class, 'destroyAnneeScolaire'])->name('annees-scolaires.destroy');
    
    Route::get('/presences', [AdminController::class, 'presences'])->name('presences');
    Route::get('/presences/{presence}/edit', [AdminController::class, 'editPresence'])->name('presences.edit');
    Route::put('/presences/{presence}', [AdminController::class, 'updatePresence'])->name('presences.update');
});

Route::middleware(['auth', 'role:professeur'])->prefix('professeur')->name('professeur.')->group(function () {
    Route::get('/dashboard', [ProfesseurController::class, 'dashboard'])->name('dashboard');
    Route::get('/notes', [ProfesseurController::class, 'notes'])->name('notes');
    Route::post('/notes', [ProfesseurController::class, 'storeNote'])->name('notes.store');
    Route::get('/assignment/{classe}/{matiere}/data', [ProfesseurController::class, 'getAssignmentData'])->name('assignment.data');
    Route::get('/presences', [ProfesseurController::class, 'presences'])->name('presences');
    Route::post('/presences', [ProfesseurController::class, 'storePresence'])->name('presences.store');
    Route::get('/classe/{classe}/matieres', [ProfesseurController::class, 'getMatieresForClasse'])->name('classe.matieres');
    Route::get('/classe/{classe}/etudiants', [ProfesseurController::class, 'getEtudiantsForClasse'])->name('classe.etudiants');
    Route::get('/course-materials', [CourseMaterialController::class, 'professorIndex'])->name('course-materials.index');
    Route::get('/course-materials/create', [CourseMaterialController::class, 'create'])->name('course-materials.create');
    Route::post('/course-materials', [CourseMaterialController::class, 'store'])->name('course-materials.store');
});

Route::middleware(['auth', 'role:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
    Route::get('/dashboard', [EtudiantController::class, 'dashboard'])->name('dashboard');
    Route::get('/notes', [EtudiantController::class, 'notes'])->name('notes');
    Route::get('/emploi-du-temps', [EtudiantController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    Route::get('/presences', [EtudiantController::class, 'presences'])->name('presences');
    Route::get('/course-materials', [CourseMaterialController::class, 'studentIndex'])->name('course-materials.index');
});

// Shared route (requires auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/course-materials/{courseMaterial}/download', [CourseMaterialController::class, 'download'])->name('course-materials.download');
});

