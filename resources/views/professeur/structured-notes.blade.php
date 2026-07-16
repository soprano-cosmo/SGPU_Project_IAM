@extends('layouts.app')

@section('title', 'Consultation structurée des notes')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-primary">Consultation structurée des notes</h1>
        </div>

        <!-- Étape 1 : Niveau -->
        <div class="mb-8 bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">
                Étape 1 : Choisir le niveau
            </h2>
            <div class="flex flex-wrap gap-4">
                @foreach($niveaux as $niveau)
                    <button 
                        class="niveau-btn px-6 py-3 rounded-lg font-semibold border-2 border-blue-500 text-blue-500 bg-white hover:bg-blue-500 hover:text-white transition cursor-pointer"
                        data-niveau="{{ $niveau }}"
                    >
                        {{ $niveau }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Étape 2 : Classe -->
        <div id="section-classes" class="mb-8 bg-white p-6 rounded-lg shadow" style="display: none;">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">
                Étape 2 : Choisir la classe
            </h2>
            <div id="classes-list" class="flex flex-wrap gap-4">
                <!-- Classes chargées via AJAX -->
            </div>
        </div>

        <!-- Étape 3 : Matière -->
        <div id="section-matieres" class="mb-8 bg-white p-6 rounded-lg shadow" style="display: none;">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">
                Étape 3 : Choisir la matière
            </h2>
            <div id="matieres-list" class="flex flex-wrap gap-4">
                <!-- Matières chargées via AJAX -->
            </div>
        </div>

        <!-- Étape 4 : Tableau des notes -->
        <div id="section-notes" class="mb-8 bg-white rounded-lg shadow" style="display: none;">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">
                    Étape 4 : Notes des étudiants
                </h2>
                <!-- Barre de recherche -->
                <div class="mb-6">
                    <input 
                        type="text" 
                        id="search-input" 
                        placeholder="Rechercher un étudiant par son nom..."
                        class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    >
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Étudiant
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Notes d'interrogation
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Notes de devoir
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Note d'examen (semestre)
                            </th>
                        </tr>
                    </thead>
                    <tbody id="notes-table-body" class="bg-white divide-y divide-gray-200">
                        <!-- Notes chargées via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM fully loaded and parsed');
            
            let selectedNiveau = null;
            let selectedClasse = null;
            let selectedMatiere = null;
            let allEtudiants = [];

            // Étape 1 : Choisir le niveau
            const niveauButtons = document.querySelectorAll('.niveau-btn');
            console.log('Found niveau buttons:', niveauButtons.length);
            
            niveauButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    console.log('Niveau button clicked:', this.dataset.niveau);
                    
                    // Réinitialiser les sélections
                    selectedNiveau = this.dataset.niveau;
                    selectedClasse = null;
                    selectedMatiere = null;
                    
                    // Mettre à jour le style des boutons niveau
                    niveauButtons.forEach(b => {
                        b.style.backgroundColor = 'white';
                        b.style.color = '#3b82f6'; // blue-500
                    });
                    this.style.backgroundColor = '#3b82f6'; // blue-500
                    this.style.color = 'white';
                    
                    // Charger les classes
                    loadClasses(selectedNiveau);
                    
                    // Cacher les sections suivantes
                    document.getElementById('section-classes').style.display = 'none';
                    document.getElementById('section-matieres').style.display = 'none';
                    document.getElementById('section-notes').style.display = 'none';
                });
            });

            function loadClasses(niveau) {
                const url = `/professeur/api/classes-by-niveau/${niveau}`;
                console.log('Loading classes from:', url);
                
                fetch(url)
                    .then(response => response.json())
                    .then(classes => {
                        console.log('Classes received:', classes);
                        const container = document.getElementById('classes-list');
                        container.innerHTML = '';
                        
                        if (classes.length > 0) {
                            classes.forEach(classe => {
                                const btn = document.createElement('button');
                                btn.className = 'classe-btn px-6 py-3 rounded-lg font-semibold border-2 border-green-500 text-green-500 bg-white hover:bg-green-500 hover:text-white transition cursor-pointer';
                                btn.dataset.classeId = classe.id;
                                btn.textContent = classe.libelle;
                                btn.style.backgroundColor = 'white';
                                btn.style.color = '#22c55e';
                                btn.addEventListener('click', function() {
                                    handleClasseClick(classe, btn);
                                });
                                container.appendChild(btn);
                            });
                        } else {
                            container.innerHTML = '<p class="text-gray-500">Aucune classe disponible pour ce niveau.</p>';
                        }
                        
                        document.getElementById('section-classes').style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Error loading classes:', error);
                        alert('Erreur lors du chargement des classes: ' + error);
                    });
            }

            function handleClasseClick(classe, clickedButton) {
                console.log('Classe selected:', classe);
                selectedClasse = classe;
                
                const classeButtons = document.querySelectorAll('.classe-btn');
                classeButtons.forEach(btn => {
                    btn.style.backgroundColor = 'white';
                    btn.style.color = '#22c55e';
                });
                clickedButton.style.backgroundColor = '#22c55e';
                clickedButton.style.color = 'white';
                
                loadMatieres(classe.id);
                
                document.getElementById('section-matieres').style.display = 'none';
                document.getElementById('section-notes').style.display = 'none';
            }

            function loadMatieres(classeId) {
                const url = `/professeur/api/matieres-by-classe/${classeId}`;
                console.log('Loading matieres from:', url);
                
                fetch(url)
                    .then(response => response.json())
                    .then(matieres => {
                        console.log('Matieres received:', matieres);
                        const container = document.getElementById('matieres-list');
                        container.innerHTML = '';
                        
                        if (matieres.length > 0) {
                            matieres.forEach(matiere => {
                                const btn = document.createElement('button');
                                btn.className = 'matiere-btn px-6 py-3 rounded-lg font-semibold border-2 border-purple-500 text-purple-500 bg-white hover:bg-purple-500 hover:text-white transition cursor-pointer';
                                btn.dataset.matiereId = matiere.id;
                                btn.textContent = matiere.libelle;
                                btn.style.backgroundColor = 'white';
                                btn.style.color = '#a855f7';
                                btn.addEventListener('click', function() {
                                    handleMatiereClick(matiere, btn);
                                });
                                container.appendChild(btn);
                            });
                        } else {
                            container.innerHTML = '<p class="text-gray-500">Aucune matière disponible pour cette classe.</p>';
                        }
                        
                        document.getElementById('section-matieres').style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Error loading matieres:', error);
                        alert('Erreur lors du chargement des matières: ' + error);
                    });
            }

            function handleMatiereClick(matiere, clickedButton) {
                console.log('Matiere selected:', matiere);
                selectedMatiere = matiere;
                
                const matiereButtons = document.querySelectorAll('.matiere-btn');
                matiereButtons.forEach(btn => {
                    btn.style.backgroundColor = 'white';
                    btn.style.color = '#a855f7';
                });
                clickedButton.style.backgroundColor = '#a855f7';
                clickedButton.style.color = 'white';
                
                loadNotes(selectedClasse.id, matiere.id);
            }

            function loadNotes(classeId, matiereId) {
                const url = `/professeur/api/notes-by-classe-matiere/${classeId}/${matiereId}`;
                console.log('Loading notes from:', url);
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Notes data received:', data);
                        allEtudiants = data.etudiants;
                        renderNotesTable(allEtudiants);
                        document.getElementById('section-notes').style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Error loading notes:', error);
                        alert('Erreur lors du chargement des notes: ' + error);
                    });
            }

            function renderNotesTable(etudiants) {
                const tbody = document.getElementById('notes-table-body');
                tbody.innerHTML = '';
                
                if (etudiants.length === 0) {
                    const tr = document.createElement('tr');
                    tr.innerHTML = '<td colspan="4" class="px-6 py-12 text-center text-gray-500">Aucun étudiant trouvé.</td>';
                    tbody.appendChild(tr);
                    return;
                }
                
                etudiants.forEach(etudiant => {
                    const notes = etudiant.notesAsEtudiant || [];
                    
                    const interrogations = notes.filter(n => n.type === 'interrogation');
                    const devoirs = notes.filter(n => n.type === 'devoir');
                    const examen = notes.find(n => n.type === 'semestre');
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap font-medium">${etudiant.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            ${interrogations.map(n => `<span class="inline-block mr-2 px-2 py-1 rounded ${n.valeur < 10 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'}">${n.valeur}</span>`).join('') || '<span class="text-gray-500">Aucune</span>'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            ${devoirs.map(n => `<span class="inline-block mr-2 px-2 py-1 rounded ${n.valeur < 10 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'}">${n.valeur}</span>`).join('') || '<span class="text-gray-500">Aucune</span>'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            ${examen ? `<span class="font-bold text-lg ${examen.valeur < 10 ? 'text-red-600' : 'text-green-600'}">${examen.valeur}/20</span>` : '<span class="text-gray-500">Aucune</span>'}
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            const searchInput = document.getElementById('search-input');
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const filteredEtudiants = allEtudiants.filter(etudiant => 
                    etudiant.name.toLowerCase().includes(searchTerm)
                );
                renderNotesTable(filteredEtudiants);
            });
        });
    </script>
@endsection
