@extends('layouts.app')

@section('title', 'Gestion des présences')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-8" style="color: #003153;">Gestion des présences</h1>

        <!-- Step-by-step filtering container -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8" style="border: 1px solid #BED6E0;">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                <!-- Step 1: Classe -->
                <div class="flex flex-col gap-2">
                    <label for="classe-select" class="font-semibold text-sm" style="color: #003153;">1. Sélectionnez la classe</label>
                    <select id="classe-select" name="classe" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;">
                        <option value="">-- Choisissez une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">{{ $classe->libelle }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Step 2: Matière (disabled initially) -->
                <div class="flex flex-col gap-2">
                    <label for="matiere-select" class="font-semibold text-sm" style="color: #003153;">2. Sélectionnez la matière</label>
                    <select id="matiere-select" name="matiere" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" disabled>
                        <option value="">-- Choisissez d'abord une classe --</option>
                    </select>
                </div>

                <!-- Step 3: Date search (only visible when all filters are set) -->
                <div id="date-search-container" class="flex flex-col gap-2 hidden">
                    <label for="date-search" class="font-semibold text-sm" style="color: #003153;">Rechercher par date</label>
                    <input type="date" id="date-search" class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;">
                </div>
            </div>
        </div>

        <!-- Presences container (only visible when all filters are selected) -->
        <div id="presences-container" class="hidden space-y-6">
            <!-- Presences will be dynamically inserted here -->
        </div>

        <!-- No data message -->
        <div id="no-data" class="text-center py-12">
            <p class="text-gray-500 text-lg">Veuillez sélectionner une classe et une matière pour voir les présences.</p>
        </div>

        <!-- Edit Presence Modal -->
        <div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold" style="color: #003153;">Modifier les présences</h3>
                    <button id="close-modal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                </div>
                <form id="edit-presences-form">
                    <div id="presences-edit-list" class="space-y-3">
                        <!-- Individual presence edit fields will be inserted here -->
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
            const classeSelect = document.getElementById('classe-select');
            const matiereSelect = document.getElementById('matiere-select');
            const dateSearch = document.getElementById('date-search');
            const presencesContainer = document.getElementById('presences-container');
            const dateSearchContainer = document.getElementById('date-search-container');
            const noDataDiv = document.getElementById('no-data');
            const editModal = document.getElementById('edit-modal');
            const closeModalBtn = document.getElementById('close-modal');
            const cancelEditBtn = document.getElementById('cancel-edit');
            const editPresencesForm = document.getElementById('edit-presences-form');
            const presencesEditList = document.getElementById('presences-edit-list');
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            let allPresencesByDate = {};
            let selectedDate = null;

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

            // Step 1: Classe change → load matieres
            classeSelect.addEventListener('change', async function() {
                const selectedClasseId = this.value;
                
                // Reset subsequent selects and presences
                matiereSelect.innerHTML = '<option value="">-- Chargement des matières --</option>';
                matiereSelect.disabled = true;
                presencesContainer.classList.add('hidden');
                dateSearchContainer.classList.add('hidden');
                noDataDiv.classList.remove('hidden');
                allPresencesByDate = {};
                
                if (selectedClasseId) {
                    try {
                        const response = await fetch(`/admin/api/classes/${selectedClasseId}/matieres`);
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

            // Step 2: Matiere change → load presences
            matiereSelect.addEventListener('change', async function() {
                const selectedClasseId = classeSelect.value;
                const selectedMatiereId = this.value;
                
                presencesContainer.innerHTML = '';
                presencesContainer.classList.add('hidden');
                dateSearchContainer.classList.add('hidden');
                noDataDiv.classList.remove('hidden');
                allPresencesByDate = {};
                
                if (selectedClasseId && selectedMatiereId) {
                    try {
                        const response = await fetch(`/admin/api/classes/${selectedClasseId}/matieres/${selectedMatiereId}/presences`);
                        allPresencesByDate = await response.json();
                        
                        renderPresences(allPresencesByDate);
                        presencesContainer.classList.remove('hidden');
                        dateSearchContainer.classList.remove('hidden');
                        noDataDiv.classList.add('hidden');
                    } catch (error) {
                        console.error('Error loading presences:', error);
                    }
                }
            });

            // Date search change
            dateSearch.addEventListener('change', function() {
                selectedDate = this.value;
                renderPresences(allPresencesByDate);
            });

            // Render presences
            function renderPresences(presencesByDate) {
                presencesContainer.innerHTML = '';
                
                const datesToShow = selectedDate ? [selectedDate] : Object.keys(presencesByDate);
                
                if (datesToShow.length === 0 || datesToShow.every(date => !presencesByDate[date])) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'bg-white rounded-xl shadow-lg p-6 text-center';
                    emptyDiv.style.border = '1px solid #BED6E0';
                    emptyDiv.innerHTML = '<p class="text-gray-500 text-lg">Aucune présence trouvée.</p>';
                    presencesContainer.appendChild(emptyDiv);
                    return;
                }

                datesToShow.sort((a, b) => new Date(b) - new Date(a)).forEach(date => {
                    const presences = presencesByDate[date];
                    if (!presences || presences.length === 0) return;

                    const dateSection = document.createElement('div');
                    dateSection.className = 'bg-white rounded-xl shadow-lg overflow-hidden';
                    dateSection.style.border = '1px solid #BED6E0';

                    const dateHeader = document.createElement('div');
                    dateHeader.style.backgroundColor = '#003153';
                    dateHeader.style.color = 'white';
                    dateHeader.className = 'px-6 py-4 font-semibold';
                    dateHeader.innerHTML = new Date(date).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                    dateSection.appendChild(dateHeader);

                    // Desktop Table
                    const tableContainer = document.createElement('div');
                    tableContainer.className = 'overflow-x-auto hidden sm:block';
                    
                    const table = document.createElement('table');
                    table.className = 'min-w-full divide-y';
                    table.style.borderColor = '#BED6E0';
                    
                    const thead = document.createElement('thead');
                    thead.style.backgroundColor = '#f8fafc';
                    thead.innerHTML = `
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #003153;">Étudiant</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #003153;">Professeur</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color: #003153;">Statut</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color: #003153;">Actions</th>
                        </tr>
                    `;
                    table.appendChild(thead);

                    const tbody = document.createElement('tbody');
                    tbody.className = 'bg-white divide-y';
                    tbody.style.borderColor = '#BED6E0';

                    presences.forEach(presence => {
                        const tr = document.createElement('tr');
                        let statusClass = '';
                        let statusText = '';
                        
                        if (presence.statut === 'present') {
                            statusClass = 'bg-green-100 text-green-800';
                            statusText = 'Présent';
                        } else if (presence.statut === 'absent') {
                            statusClass = 'bg-red-100 text-red-800';
                            statusText = 'Absent';
                        } else {
                            statusClass = 'bg-yellow-100 text-yellow-800';
                            statusText = 'Retard';
                        }

                        tr.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap font-medium" style="color: #003153;">
                                ${presence.etudiant.name}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                ${presence.professeur.name}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold ${statusClass}">${statusText}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button class="edit-btn px-3 py-1 rounded text-sm mr-2" style="background-color: #3B8AB1; color: white;" data-date="${date}" data-presence-id="${presence.id}">
                                    ✏️ Modifier
                                </button>
                                <button class="delete-btn px-3 py-1 rounded text-sm" style="background-color: #dc2626; color: white;" data-presence-id="${presence.id}">
                                    🗑️ Supprimer
                                </button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });

                    table.appendChild(tbody);
                    tableContainer.appendChild(table);
                    dateSection.appendChild(tableContainer);

                    // Mobile Cards
                    const mobileCardsContainer = document.createElement('div');
                    mobileCardsContainer.className = 'sm:hidden p-4 space-y-4';
                    
                    presences.forEach(presence => {
                        let statusClass = '';
                        let statusText = '';
                        
                        if (presence.statut === 'present') {
                            statusClass = 'bg-green-100 text-green-800';
                            statusText = 'Présent';
                        } else if (presence.statut === 'absent') {
                            statusClass = 'bg-red-100 text-red-800';
                            statusText = 'Absent';
                        } else {
                            statusClass = 'bg-yellow-100 text-yellow-800';
                            statusText = 'Retard';
                        }

                        const mobileCard = document.createElement('div');
                        mobileCard.className = 'p-4 rounded-lg border';
                        mobileCard.style.borderColor = '#BED6E0';
                        mobileCard.innerHTML = `
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-semibold" style="color: #003153;">${presence.etudiant.name}</h4>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold ${statusClass}">${statusText}</span>
                            </div>
                            <p class="text-sm text-gray-700 mb-3">
                                <span class="font-medium">Professeur:</span> ${presence.professeur.name}
                            </p>
                            <div class="flex gap-2">
                                <button class="edit-btn px-3 py-1 rounded text-sm" style="background-color: #3B8AB1; color: white;" data-date="${date}" data-presence-id="${presence.id}">
                                    ✏️ Modifier
                                </button>
                                <button class="delete-btn px-3 py-1 rounded text-sm" style="background-color: #dc2626; color: white;" data-presence-id="${presence.id}">
                                    🗑️ Supprimer
                                </button>
                            </div>
                        `;
                        mobileCardsContainer.appendChild(mobileCard);
                    });

                    dateSection.appendChild(mobileCardsContainer);
                    presencesContainer.appendChild(dateSection);
                });

                // Attach event listeners
                attachButtonListeners();
            }

            function attachButtonListeners() {
                // Edit buttons
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const date = this.getAttribute('data-date');
                        const presencesForDate = allPresencesByDate[date];
                        openEditModal(presencesForDate);
                    });
                });

                // Delete buttons
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const presenceId = this.getAttribute('data-presence-id');
                        if (confirm('Êtes-vous sûr de vouloir supprimer définitivement cette fiche de présence ?')) {
                            deletePresence(presenceId);
                        }
                    });
                });
            }

            function openEditModal(presences) {
                presencesEditList.innerHTML = '';
                
                presences.forEach(presence => {
                    let statusClass = '';
                    let statusText = '';
                    
                    if (presence.statut === 'present') {
                        statusClass = 'bg-green-100 text-green-800';
                        statusText = 'Présent';
                    } else if (presence.statut === 'absent') {
                        statusClass = 'bg-red-100 text-red-800';
                        statusText = 'Absent';
                    } else {
                        statusClass = 'bg-yellow-100 text-yellow-800';
                        statusText = 'Retard';
                    }

                    const div = document.createElement('div');
                    div.className = 'flex items-center justify-between p-3 border rounded-lg';
                    div.style.borderColor = '#BED6E0';
                    div.innerHTML = `
                        <div class="flex items-center gap-4">
                            <span class="font-medium" style="color: #003153;">${presence.etudiant.name}</span>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold ${statusClass}">${statusText}</span>
                        </div>
                        <input type="hidden" name="presence_ids[]" value="${presence.id}">
                        <select name="statuts[]" class="border rounded-lg p-2" style="border-color: #BED6E0;">
                            <option value="present" ${presence.statut === 'present' ? 'selected' : ''}>Présent</option>
                            <option value="absent" ${presence.statut === 'absent' ? 'selected' : ''}>Absent</option>
                            <option value="retard" ${presence.statut === 'retard' ? 'selected' : ''}>Retard</option>
                        </select>
                    `;
                    presencesEditList.appendChild(div);
                });
                
                editModal.classList.remove('hidden');
            }

            function closeEditModal() {
                editModal.classList.add('hidden');
                editPresencesForm.reset();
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
            editPresencesForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const presenceIds = Array.from(document.querySelectorAll('input[name="presence_ids[]"]')).map(input => input.value);
                const statuts = Array.from(document.querySelectorAll('select[name="statuts[]"]')).map(select => select.value);
                
                let successCount = 0;
                
                for (let i = 0; i < presenceIds.length; i++) {
                    try {
                        const response = await fetch(`/admin/presences/${presenceIds[i]}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new URLSearchParams({
                                _token: '{{ csrf_token() }}',
                                _method: 'PUT',
                                statut: statuts[i]
                            })
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            successCount++;
                            
                            // Update the presence in allPresencesByDate
                            for (const date in allPresencesByDate) {
                                const index = allPresencesByDate[date].findIndex(p => p.id == presenceIds[i]);
                                if (index !== -1) {
                                    allPresencesByDate[date][index] = result.presence;
                                }
                            }
                        }
                    } catch (error) {
                        console.error('Error updating presence:', error);
                    }
                }
                
                if (successCount === presenceIds.length) {
                    renderPresences(allPresencesByDate);
                    showToast('Présences mises à jour avec succès !');
                    closeEditModal();
                } else {
                    showToast('Erreur lors de la mise à jour des présences.', 'error');
                }
            });

            async function deletePresence(presenceId) {
                try {
                    const response = await fetch(`/admin/presences/${presenceId}`, {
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
                        // Remove the presence from allPresencesByDate
                        for (const date in allPresencesByDate) {
                            allPresencesByDate[date] = allPresencesByDate[date].filter(p => p.id != presenceId);
                            if (allPresencesByDate[date].length === 0) {
                                delete allPresencesByDate[date];
                            }
                        }
                        
                        renderPresences(allPresencesByDate);
                        showToast('Présence supprimée avec succès !');
                    }
                } catch (error) {
                    console.error('Error deleting presence:', error);
                    showToast('Erreur lors de la suppression de la présence.', 'error');
                }
            }
        });
    </script>
@endsection
