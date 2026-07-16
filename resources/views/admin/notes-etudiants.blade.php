@extends('layouts.app')

@section('title', 'Notes des étudiants')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-8" style="color: #003153;">Notes des étudiants</h1>

        <!-- Step-by-step filtering container -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8" style="border: 1px solid #BED6E0;">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                <!-- Step 1: Semester -->
                <div class="flex flex-col gap-2">
                    <label for="semestre-select" class="font-semibold text-sm" style="color: #003153;">1. Sélectionnez le semestre</label>
                    <select id="semestre-select" name="semestre" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;">
                        <option value="">-- Choisissez un semestre --</option>
                        @foreach($semestres as $semestre)
                            <option value="{{ $semestre }}">Semestre {{ $semestre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Step 2: Classe (disabled initially) -->
                <div class="flex flex-col gap-2">
                    <label for="classe-select" class="font-semibold text-sm" style="color: #003153;">2. Sélectionnez la classe</label>
                    <select id="classe-select" name="classe" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" disabled>
                        <option value="">-- Choisissez d'abord un semestre --</option>
                    </select>
                </div>

                <!-- Step 3: Matière (disabled initially) -->
                <div class="flex flex-col gap-2">
                    <label for="matiere-select" class="font-semibold text-sm" style="color: #003153;">3. Sélectionnez la matière</label>
                    <select id="matiere-select" name="matiere" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" disabled>
                        <option value="">-- Choisissez d'abord une classe --</option>
                    </select>
                </div>

                <!-- Search bar (only visible when notes are loaded) -->
                <div id="search-container" class="flex flex-col gap-2 hidden">
                    <label for="student-search" class="font-semibold text-sm" style="color: #003153;">Rechercher un étudiant</label>
                    <input type="text" id="student-search" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" placeholder="Nom ou prénom de l'étudiant...">
                </div>
            </div>
        </div>

        <!-- Notes container (only visible when all filters are selected) -->
        <div id="notes-container" class="bg-white rounded-xl shadow-lg overflow-hidden hidden" style="border: 1px solid #BED6E0;">
            <!-- Desktop Table -->
            <div class="overflow-x-auto hidden sm:block">
                <table class="min-w-full divide-y" style="border-color: #BED6E0;">
                    <thead style="background-color: #003153;">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Étudiant</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Classe</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Niveau Licence</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Matière</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Note</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Professeur</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="notes-tbody" class="bg-white divide-y" style="border-color: #BED6E0;">
                        <!-- Notes will be dynamically inserted here -->
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div id="notes-mobile-container" class="sm:hidden p-4 space-y-4">
                <!-- Mobile cards will be dynamically inserted here -->
            </div>
        </div>

        <!-- No data message -->
        <div id="no-data" class="text-center py-12 hidden">
            <p class="text-gray-500 text-lg">Veuillez sélectionner un semestre, une classe et une matière pour voir les notes.</p>
        </div>

        <!-- Edit Note Modal -->
        <div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold" style="color: #003153;">Modifier la note</h3>
                    <button id="close-modal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                </div>
                <form id="edit-note-form">
                    <input type="hidden" id="edit-note-id">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2" style="color: #003153;">Étudiant</label>
                            <input type="text" id="edit-student-name" class="w-full border rounded-lg p-3 bg-gray-100" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2" style="color: #003153;">Matière</label>
                            <input type="text" id="edit-matiere-name" class="w-full border rounded-lg p-3 bg-gray-100" readonly>
                        </div>
                        <div>
                            <label for="edit-valeur" class="block text-sm font-semibold mb-2" style="color: #003153;">Note <span class="text-sm text-gray-500">(0-20)</span></label>
                            <input type="number" id="edit-valeur" min="0" max="20" step="0.5" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" required>
                        </div>
                        <div>
                            <label for="edit-type" class="block text-sm font-semibold mb-2" style="color: #003153;">Type</label>
                            <select id="edit-type" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" required>
                                <option value="devoir">Devoir</option>
                                <option value="examen">Examen</option>
                                <option value="interrogation">Interrogation</option>
                                <option value="projet">Projet</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit-commentaire" class="block text-sm font-semibold mb-2" style="color: #003153;">Commentaire</label>
                            <textarea id="edit-commentaire" rows="3" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" id="cancel-edit" class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg text-white" style="background-color: #3B8AB1;">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Toast Notification -->
        <div id="toast" class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-y-20 opacity-0 transition-all duration-300">
            <span id="toast-message"></span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const semestreSelect = document.getElementById('semestre-select');
            const classeSelect = document.getElementById('classe-select');
            const matiereSelect = document.getElementById('matiere-select');
            const studentSearch = document.getElementById('student-search');
            const notesTbody = document.getElementById('notes-tbody');
            const notesContainer = document.getElementById('notes-container');
            const searchContainer = document.getElementById('search-container');
            const noDataDiv = document.getElementById('no-data');
            const editModal = document.getElementById('edit-modal');
            const closeModalBtn = document.getElementById('close-modal');
            const cancelEditBtn = document.getElementById('cancel-edit');
            const editNoteForm = document.getElementById('edit-note-form');
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            let allNotes = [];

            // Toast notification function
            function showToast(message, type = 'success') {
                toastMessage.textContent = message;
                toast.className = `fixed bottom-4 right-4 text-white px-6 py-3 rounded-lg shadow-lg transition-all duration-300 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
                toast.style.transform = 'translateY(0)';
                toast.style.opacity = '1';
                setTimeout(() => {
                    toast.style.transform = 'translateY(20px)';
                    toast.style.opacity = '0';
                }, 3000);
            }

            // Step 1: Semestre change → load classes
            semestreSelect.addEventListener('change', async function() {
                const selectedSemestre = this.value;
                
                // Reset subsequent selects and notes
                classeSelect.innerHTML = '<option value="">-- Chargement des classes... --</option>';
                classeSelect.disabled = true;
                matiereSelect.innerHTML = '<option value="">-- Choisissez d\'abord une classe --</option>';
                matiereSelect.disabled = true;
                notesContainer.classList.add('hidden');
                searchContainer.classList.add('hidden');
                noDataDiv.classList.remove('hidden');
                
                if (selectedSemestre) {
                    try {
                        const response = await fetch(`/admin/api/classes-by-semestre/${selectedSemestre}`);
                        const classes = await response.json();
                        
                        classeSelect.innerHTML = '<option value="">-- Sélectionnez une classe --</option>';
                        classes.forEach(classe => {
                            const option = document.createElement('option');
                            option.value = classe.id;
                            option.textContent = classe.libelle;
                            classeSelect.appendChild(option);
                        });
                        
                        classeSelect.disabled = false;
                    } catch (error) {
                        console.error('Error loading classes:', error);
                        classeSelect.innerHTML = '<option value="">-- Erreur de chargement --</option>';
                    }
                }
            });

            // Step 2: Classe change → load matieres
            classeSelect.addEventListener('change', async function() {
                const selectedClasse = this.value;
                const selectedSemestre = semestreSelect.value;
                
                matiereSelect.innerHTML = '<option value="">-- Chargement des matières... --</option>';
                matiereSelect.disabled = true;
                notesContainer.classList.add('hidden');
                searchContainer.classList.add('hidden');
                
                if (selectedClasse && selectedSemestre) {
                    try {
                        const response = await fetch(`/admin/api/matieres-by-classe-semestre/${selectedClasse}/${selectedSemestre}`);
                        const matieres = await response.json();
                        
                        matiereSelect.innerHTML = '<option value="">-- Sélectionnez une matière --</option>';
                        matieres.forEach(matiere => {
                            const option = document.createElement('option');
                            option.value = matiere.id;
                            option.textContent = matiere.libelle;
                            matiereSelect.appendChild(option);
                        });
                        
                        matiereSelect.disabled = false;
                    } catch (error) {
                        console.error('Error loading matieres:', error);
                        matiereSelect.innerHTML = '<option value="">-- Erreur de chargement --</option>';
                    }
                }
            });

            // Step 3: Matiere change → load notes
            matiereSelect.addEventListener('change', async function() {
                const selectedMatiere = this.value;
                const selectedClasse = classeSelect.value;
                const selectedSemestre = semestreSelect.value;
                
                if (selectedMatiere && selectedClasse && selectedSemestre) {
                    try {
                        const response = await fetch(`/admin/api/notes-by-classe-matiere-semestre/${selectedClasse}/${selectedMatiere}/${selectedSemestre}`);
                        allNotes = await response.json();
                        
                        renderNotes(allNotes);
                        notesContainer.classList.remove('hidden');
                        searchContainer.classList.remove('hidden');
                        noDataDiv.classList.add('hidden');
                    } catch (error) {
                        console.error('Error loading notes:', error);
                    }
                }
            });

            // Search functionality
            studentSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const filteredNotes = allNotes.filter(note => {
                    const studentName = (note.etudiant.name || '').toLowerCase();
                    return studentName.includes(searchTerm);
                });
                renderNotes(filteredNotes);
            });

            // Render notes in table and mobile cards
            function renderNotes(notes) {
                notesTbody.innerHTML = '';
                const notesMobileContainer = document.getElementById('notes-mobile-container');
                notesMobileContainer.innerHTML = '';
                
                if (notes.length === 0) {
                    // Desktop: empty row
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            Aucune note trouvée.
                        </td>
                    `;
                    notesTbody.appendChild(tr);
                    
                    // Mobile: empty message
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'text-center py-8 text-gray-500';
                    emptyDiv.textContent = 'Aucune note trouvée.';
                    notesMobileContainer.appendChild(emptyDiv);
                    
                    return;
                }

                notes.forEach(note => {
                    const isLowNote = note.valeur < 10;
                    
                    // Desktop row
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap font-medium" style="color: #003153;">
                            ${note.etudiant.name}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                            ${note.etudiant.classe?.libelle || 'Aucune'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                            ${note.niveau_licence || note.etudiant.niveau_licence || '-'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                            ${note.matiere?.libelle || 'Matière inconnue'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-semibold" style="color: ${isLowNote ? '#dc2626' : '#059669'};">
                            ${note.valeur}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 capitalize">
                            ${note.type}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                            ${note.professeur?.name || 'Aucun professeur'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button class="edit-btn px-3 py-1 rounded text-sm mr-2" style="background-color: #3B8AB1; color: white;" data-id="${note.id}">
                                ✏️ Modifier
                            </button>
                            <button class="delete-btn px-3 py-1 rounded text-sm" style="background-color: #dc2626; color: white;" data-id="${note.id}">
                                🗑️ Supprimer
                            </button>
                        </td>
                    `;
                    notesTbody.appendChild(tr);

                    // Mobile card
                    const mobileCard = document.createElement('div');
                    mobileCard.className = 'p-4 rounded-lg border';
                    mobileCard.style.borderColor = '#BED6E0';
                    mobileCard.innerHTML = `
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-semibold" style="color: #003153;">${note.etudiant.name}</h4>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: ${isLowNote ? '#fee2e2' : '#d1fae5'}; color: ${isLowNote ? '#dc2626' : '#059669'};">
                                ${note.valeur}
                            </span>
                        </div>
                        <p class="text-sm text-gray-700 mb-1">
                            <span class="font-medium">Matière:</span> ${note.matiere?.libelle || 'Matière inconnue'}
                        </p>
                        <p class="text-sm text-gray-700 mb-1">
                            <span class="font-medium">Type:</span> ${note.type}
                        </p>
                        <p class="text-sm text-gray-700 mb-3">
                            <span class="font-medium">Professeur:</span> ${note.professeur?.name || 'Aucun professeur'}
                        </p>
                        <div class="flex gap-2">
                            <button class="edit-btn px-3 py-1 rounded text-sm" style="background-color: #3B8AB1; color: white;" data-id="${note.id}">
                                ✏️ Modifier
                            </button>
                            <button class="delete-btn px-3 py-1 rounded text-sm" style="background-color: #dc2626; color: white;" data-id="${note.id}">
                                🗑️ Supprimer
                            </button>
                        </div>
                    `;
                    notesMobileContainer.appendChild(mobileCard);
                });

                // Attach event listeners to buttons
                attachButtonListeners();
            }

            function attachButtonListeners() {
                // Edit buttons
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const noteId = this.getAttribute('data-id');
                        const note = allNotes.find(n => n.id == noteId);
                        if (note) {
                            openEditModal(note);
                        }
                    });
                });

                // Delete buttons
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const noteId = this.getAttribute('data-id');
                        if (confirm('Êtes-vous sûr de vouloir supprimer définitivement la note de cet étudiant ?')) {
                            deleteNote(noteId);
                        }
                    });
                });
            }

            function openEditModal(note) {
                document.getElementById('edit-note-id').value = note.id;
                document.getElementById('edit-student-name').value = note.etudiant.name;
                document.getElementById('edit-matiere-name').value = note.matiere?.libelle || 'Matière inconnue';
                document.getElementById('edit-valeur').value = note.valeur;
                document.getElementById('edit-type').value = note.type;
                document.getElementById('edit-commentaire').value = note.commentaire || '';
                editModal.classList.remove('hidden');
            }

            function closeEditModal() {
                editModal.classList.add('hidden');
                editNoteForm.reset();
            }

            closeModalBtn.addEventListener('click', closeEditModal);
            cancelEditBtn.addEventListener('click', closeEditModal);

            // Close modal when clicking outside
            editModal.addEventListener('click', function(e) {
                if (e.target === editModal) {
                    closeEditModal();
                }
            });

            // Handle edit form submission
            editNoteForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const noteId = document.getElementById('edit-note-id').value;
                const data = {
                    valeur: document.getElementById('edit-valeur').value,
                    type: document.getElementById('edit-type').value,
                    commentaire: document.getElementById('edit-commentaire').value,
                    _token: '{{ csrf_token() }}',
                    _method: 'PUT'
                };

                try {
                    const response = await fetch(`/admin/notes/${noteId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams(data)
                    });
                    const result = await response.json();

                    if (result.success) {
                        // Update the note in allNotes array
                        const index = allNotes.findIndex(n => n.id == noteId);
                        if (index !== -1) {
                            allNotes[index] = result.note;
                        }
                        // Re-render the table
                        renderNotes(allNotes);
                        showToast('Note mise à jour avec succès !');
                        closeEditModal();
                    }
                } catch (error) {
                    console.error('Error updating note:', error);
                    showToast('Erreur lors de la mise à jour de la note.', 'error');
                }
            });

            async function deleteNote(noteId) {
                try {
                    const response = await fetch(`/admin/notes/${noteId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams({
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE'
                        })
                    });
                    const result = await response.json();

                    if (result.success) {
                        // Remove the note from allNotes array
                        allNotes = allNotes.filter(n => n.id != noteId);
                        // Re-render the table
                        renderNotes(allNotes);
                        showToast('Note supprimée avec succès !');
                    }
                } catch (error) {
                    console.error('Error deleting note:', error);
                    showToast('Erreur lors de la suppression de la note.', 'error');
                }
            }
        });
    </script>
@endsection
