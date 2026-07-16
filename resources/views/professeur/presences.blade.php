@extends('layouts.app')

@section('title', 'Gestion des présences')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Fiche d'émargement</h1>

        <!-- Étape 1: Sélectionner l'affectation -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">1. Sélectionnez votre cours</h2>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Classe & Matière</label>
                <select id="presence-assignment-select" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Sélectionnez un cours...</option>
                    @foreach($assignments as $assignment)
                        <option value="{{ $assignment->classe_id }}|{{ $assignment->matiere_id }}">
                            {{ $assignment->classe_libelle }} - {{ $assignment->matiere_libelle }} ({{ $assignment->classe_niveau }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Étape 2: Formulaire de saisie -->
        <div id="presence-form-container" class="bg-white p-6 rounded-lg shadow mb-8 hidden">
            <h2 class="text-xl font-bold mb-4">2. Enregistrez les présences</h2>
            
            <!-- Informations fixes -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="text-sm font-semibold text-blue-800 mb-2">Informations du cours</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-xs text-gray-500">Classe</span>
                        <p id="presence-info-classe" class="font-semibold text-gray-800">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Matière</span>
                        <p id="presence-info-matiere" class="font-semibold text-gray-800">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Niveau Licence</span>
                        <p id="presence-info-niveau" class="font-semibold text-gray-800">-</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('professeur.presences.store') }}">
                @csrf
                <!-- Champs cachés -->
                <input type="hidden" id="presence-assignment-classe-id" name="assignment_classe_id">
                <input type="hidden" id="presence-assignment-matiere-id" name="assignment_matiere_id">

                <!-- Liste des étudiants -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-4">Étudiants</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                </tr>
                            </thead>
                            <tbody id="presence-etudiants-list" class="bg-white divide-y divide-gray-200">
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                        Enregistrer les présences
                    </button>
                </div>
            </form>
        </div>

        <!-- Historique des présences -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Historique récent</h2>
            @if($historique->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($historique as $presence)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($presence->date)->translatedFormat('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $presence->classe->libelle }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $presence->matiere->libelle }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $presence->etudiant->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($presence->statut === 'present')
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Présent</span>
                                        @else
                                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Absent</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">
                    {{ $historique->links() }}
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Aucune présence enregistrée pour le moment.</p>
            @endif
        </div>

        <script>
            const presenceAssignmentSelect = document.getElementById('presence-assignment-select');
            const presenceFormContainer = document.getElementById('presence-form-container');
            const presenceEtudiantsList = document.getElementById('presence-etudiants-list');
            const presenceInfoClasse = document.getElementById('presence-info-classe');
            const presenceInfoMatiere = document.getElementById('presence-info-matiere');
            const presenceInfoNiveau = document.getElementById('presence-info-niveau');
            const presenceAssignmentClasseId = document.getElementById('presence-assignment-classe-id');
            const presenceAssignmentMatiereId = document.getElementById('presence-assignment-matiere-id');

            presenceAssignmentSelect.addEventListener('change', async function() {
                const value = this.value;
                
                // Réinitialiser
                presenceFormContainer.classList.add('hidden');
                presenceEtudiantsList.innerHTML = '';

                if (value) {
                    const [classeId, matiereId] = value.split('|');
                    
                    try {
                        const response = await fetch(`/professeur/assignment/${classeId}/${matiereId}/data`);
                        const data = await response.json();
                        
                        // Mettre à jour les informations affichées
                        presenceInfoClasse.textContent = data.classe.libelle;
                        presenceInfoMatiere.textContent = data.matiere.libelle;
                        presenceInfoNiveau.textContent = data.classe.niveau_licence;
                        
                        // Mettre à jour les champs cachés
                        presenceAssignmentClasseId.value = classeId;
                        presenceAssignmentMatiereId.value = matiereId;
                        
                        // Générer la liste des étudiants
                        data.etudiants.forEach(etudiant => {
                            const statutExistant = data.presencesExistantes[etudiant.id];
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-6 py-4 whitespace-nowrap font-medium">${etudiant.name}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${data.classe.libelle}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${etudiant.niveau_licence || data.classe.niveau_licence}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-4">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="presences[${etudiant.id}]" value="present" ${statutExistant === 'present' || !statutExistant ? 'checked' : ''} class="w-5 h-5 text-green-600">
                                            <span class="font-semibold text-green-700">Présent</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="presences[${etudiant.id}]" value="absent" ${statutExistant === 'absent' ? 'checked' : ''} class="w-5 h-5 text-red-600">
                                            <span class="font-semibold text-red-700">Absent</span>
                                        </label>
                                    </div>
                                </td>
                            `;
                            presenceEtudiantsList.appendChild(row);
                        });
                        
                        // Afficher le formulaire
                        presenceFormContainer.classList.remove('hidden');
                    } catch (error) {
                        console.error('Erreur lors du chargement des données:', error);
                        alert('Une erreur est survenue. Veuillez réessayer.');
                    }
                }
            });
        </script>
    </div>
@endsection
