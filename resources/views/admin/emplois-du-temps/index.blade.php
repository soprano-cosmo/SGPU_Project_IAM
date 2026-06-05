@extends('layouts.app')

@section('title', 'Gestion des Emplois du Temps')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Gestion des Emplois du Temps</h1>

        <!-- Classe Selection -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="classe-select">
                Sélectionner une classe
            </label>
            <select id="classe-select" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">-- Choisir une classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">{{ $classe->libelle }} ({{ $classe->filiere->libelle }})</option>
                @endforeach
            </select>
        </div>

        <!-- Timetable Grid -->
        <div id="timetable-container" class="hidden">
            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours</th>
                        </tr>
                    </thead>
                    <tbody id="timetable-body" class="bg-white divide-y divide-gray-200">
                        <!-- Will be populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const JOURS = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        let matieresDisponibles = [];

        const classeSelect = document.getElementById('classe-select');
        const timetableContainer = document.getElementById('timetable-container');
        const timetableBody = document.getElementById('timetable-body');

        // Store matieres for current classe in global variable for easy access
        classeSelect.addEventListener('change', async function() {
            const classeId = this.value;
            if (!classeId) {
                timetableContainer.classList.add('hidden');
                return;
            }

            try {
                // Fetch matieres for selected classe
                const matieresResponse = await fetch(`/admin/classe/${classeId}/matieres`);
                matieresDisponibles = await matieresResponse.json();

                // Fetch current emploi du temps
                const emploiResponse = await fetch(`/admin/classe/${classeId}/emploi-du-temps`);
                const emploiDuTemps = await emploiResponse.json();

                // Render timetable
                renderTimetable(classeId, emploiDuTemps);
                timetableContainer.classList.remove('hidden');
            } catch (error) {
                console.error('Erreur lors du chargement:', error);
            }
        });

        // Render the full timetable
        function renderTimetable(classeId, emploiDuTemps) {
            timetableBody.innerHTML = '';
            JOURS.forEach(jour => {
                const coursDuJour = emploiDuTemps[jour] || [];
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">${jour}</td>
                    <td class="px-6 py-4" id="cours-${jour}">
                        ${renderCoursList(coursDuJour)}
                        ${coursDuJour.length < 3 ? renderAddForm(classeId, jour) : ''}
                    </td>
                `;
                timetableBody.appendChild(row);
            });
        }

        // Render existing courses
        function renderCoursList(cours) {
            if (cours.length === 0) return '';
            let html = '<div class="space-y-3 mb-4">';
            cours.forEach(c => {
                html += `
                    <div class="bg-blue-50 border border-blue-200 p-3 rounded-lg flex justify-between items-center">
                        <div>
                            <div class="font-bold text-blue-800">${c.matiere.libelle}</div>
                            <div class="text-sm text-gray-600">
                                Prof: ${c.professeur.name} | ${c.heure_debut} - ${c.heure_fin}
                                ${c.salle ? `| Salle: ${c.salle}` : ''}
                            </div>
                        </div>
                        <form method="POST" action="/admin/emplois-du-temps/${c.id}" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium">
                                Supprimer
                            </button>
                        </form>
                    </div>
                `;
            });
            html += '</div>';
            return html;
        }

        // Render add course form
        function renderAddForm(classeId, jour) {
            let matieresOptions = '<option value="">-- Choisir une matière --</option>';
            matieresDisponibles.forEach(m => {
                matieresOptions += `<option value="${m.id}" data-prof-name="${m.professeur_name}" data-prof-id="${m.professeur_id}">${m.libelle}</option>`;
            });

            return `
                <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg">
                    <h4 class="font-medium mb-3 text-gray-700">Ajouter un cours</h4>
                    <form method="POST" action="/admin/emplois-du-temps">
                        @csrf
                        <input type="hidden" name="classe_id" value="${classeId}">
                        <input type="hidden" name="jour" value="${jour}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Matière</label>
                                <select name="matiere_id" class="matiere-select shadow border rounded w-full py-1.5 px-2 text-sm" required>
                                    ${matieresOptions}
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Professeur</label>
                                <input type="text" class="prof-name shadow border rounded w-full py-1.5 px-2 text-sm bg-gray-100" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure début</label>
                                <input type="time" name="heure_debut" class="shadow border rounded w-full py-1.5 px-2 text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin</label>
                                <input type="time" name="heure_fin" class="shadow border rounded w-full py-1.5 px-2 text-sm" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Salle (optionnel)</label>
                            <input type="text" name="salle" class="shadow border rounded w-full py-1.5 px-2 text-sm">
                        </div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium">
                            Ajouter
                        </button>
                    </form>
                </div>
            `;
        }

        // Add event listener to matiere select elements (for dynamic prof name)
        timetableBody.addEventListener('change', function(e) {
            if (e.target.classList.contains('matiere-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const profNameInput = e.target.closest('div.grid').querySelector('.prof-name');
                if (selectedOption && selectedOption.dataset.profName) {
                    profNameInput.value = selectedOption.dataset.profName;
                } else {
                    profNameInput.value = '';
                }
            }
        });
    </script>
@endsection
