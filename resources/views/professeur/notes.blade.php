@extends('layouts.app')

@section('title', 'Gérer les notes')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Gérer les notes</h1>

        <!-- Étape 1: Sélectionner l'affectation (Classe + Matière) -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-bold mb-4">1. Sélectionnez votre affectation</h2>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Classe & Matière</label>
                <select id="assignment-select" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Sélectionnez une affectation...</option>
                    @foreach($assignments as $assignment)
                        <option value="{{ $assignment->classe_id }}|{{ $assignment->matiere_id }}">
                            {{ $assignment->classe_libelle }} - {{ $assignment->matiere_libelle }} ({{ $assignment->classe_niveau }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Étape 2: Formulaire de saisie de note (affiché seulement après sélection) -->
        <div id="note-form-container" class="bg-white p-6 rounded-lg shadow hidden">
            <h2 class="text-xl font-bold mb-4">2. Ajouter une note</h2>

            <!-- Informations fixes (affichées seulement, pas modifiables) -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="text-sm font-semibold text-blue-800 mb-2">Informations du cours</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-xs text-gray-500">Classe</span>
                        <p id="info-classe" class="font-semibold text-gray-800">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Matière</span>
                        <p id="info-matiere" class="font-semibold text-gray-800">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Niveau Licence</span>
                        <p id="info-niveau" class="font-semibold text-gray-800">-</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('professeur.notes.store') }}">
                @csrf
                <!-- Champs cachés pour les IDs (automatiques) -->
                <input type="hidden" id="assignment-classe-id" name="assignment_classe_id">
                <input type="hidden" id="assignment-matiere-id" name="assignment_matiere_id">

                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Étudiant</label>
                        <select id="etudiant-select" name="etudiant_id" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            <option value="">Sélectionnez un étudiant...</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Type de note</label>
                        <select name="type" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            <option value="interrogation">Interrogation</option>
                            <option value="devoir">Devoir</option>
                            <option value="semestre">Semestre</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Note (0 - 20)</label>
                        <input type="number" step="0.01" min="0" max="20" name="valeur" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Commentaire (optionnel)</label>
                        <textarea name="commentaire" rows="3" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Enregistrer la note
                    </button>
                </div>
            </form>
        </div>

        <script>
            const assignmentSelect = document.getElementById('assignment-select');
            const noteFormContainer = document.getElementById('note-form-container');
            const etudiantSelect = document.getElementById('etudiant-select');
            const infoClasse = document.getElementById('info-classe');
            const infoMatiere = document.getElementById('info-matiere');
            const infoNiveau = document.getElementById('info-niveau');
            const assignmentClasseId = document.getElementById('assignment-classe-id');
            const assignmentMatiereId = document.getElementById('assignment-matiere-id');

            assignmentSelect.addEventListener('change', async function() {
                const value = this.value;
                
                // Réinitialiser le formulaire
                noteFormContainer.classList.add('hidden');
                etudiantSelect.innerHTML = '<option value="">Sélectionnez un étudiant...</option>';

                if (value) {
                    const [classeId, matiereId] = value.split('|');
                    
                    try {
                        const response = await fetch(`/professeur/assignment/${classeId}/${matiereId}/data`);
                        const data = await response.json();
                        
                        // Mettre à jour les informations affichées
                        infoClasse.textContent = data.classe.libelle;
                        infoMatiere.textContent = data.matiere.libelle;
                        infoNiveau.textContent = data.classe.niveau_licence;
                        
                        // Mettre à jour les champs cachés
                        assignmentClasseId.value = classeId;
                        assignmentMatiereId.value = matiereId;
                        
                        // Remplir la liste des étudiants
                        data.etudiants.forEach(etudiant => {
                            const option = document.createElement('option');
                            option.value = etudiant.id;
                            option.textContent = etudiant.name;
                            etudiantSelect.appendChild(option);
                        });
                        
                        // Afficher le formulaire
                        noteFormContainer.classList.remove('hidden');
                    } catch (error) {
                        console.error('Erreur lors du chargement des données:', error);
                        alert('Une erreur est survenue. Veuillez réessayer.');
                    }
                }
            });
        </script>
    </div>
@endsection
