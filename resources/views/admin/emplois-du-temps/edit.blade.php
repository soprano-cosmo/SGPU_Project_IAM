@extends('layouts.app')

@section('title', 'Modifier un cours')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Modifier un cours</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('admin.emplois-du-temps.update', $emploiDuTemps) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Classe -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Classe</label>
                        <select name="classe_id" id="classe_id" required class="shadow border rounded w-full py-3 px-4 text-gray-700">
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ $emploiDuTemps->classe_id == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->libelle }} ({{ $classe->filiere->libelle }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Matière -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Matière</label>
                        <select name="matiere_id" id="matiere_id" required class="shadow border rounded w-full py-3 px-4 text-gray-700">
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" data-professeur="{{ $matiere->professeur->name ?? 'Non assigné' }}" {{ $emploiDuTemps->matiere_id == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Professeur (read-only) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Professeur</label>
                        <input type="text" id="professeur_name" value="{{ $emploiDuTemps->professeur->name ?? '' }}" readonly class="shadow border rounded w-full py-3 px-4 text-gray-700 bg-gray-100 cursor-not-allowed">
                    </div>

                    <!-- Jour -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jour</label>
                        <select name="jour" required class="shadow border rounded w-full py-3 px-4 text-gray-700">
                            @php $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']; @endphp
                            @foreach($jours as $jour)
                                <option value="{{ $jour }}" {{ $emploiDuTemps->jour == $jour ? 'selected' : '' }}>
                                    {{ $jour }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Heure début et fin -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Heure de début</label>
                            <input type="time" name="heure_debut" value="{{ $emploiDuTemps->heure_debut }}" required class="shadow border rounded w-full py-3 px-4 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Heure de fin</label>
                            <input type="time" name="heure_fin" value="{{ $emploiDuTemps->heure_fin }}" required class="shadow border rounded w-full py-3 px-4 text-gray-700">
                        </div>
                    </div>

                    <!-- Salle -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Salle (optionnel)</label>
                        <input type="text" name="salle" value="{{ $emploiDuTemps->salle }}" class="shadow border rounded w-full py-3 px-4 text-gray-700">
                    </div>

                    <!-- Boutons -->
                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-3 rounded transition">
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('admin.emplois-du-temps') }}" class="text-gray-600 hover:text-gray-800 font-semibold px-4 py-3 rounded transition">
                            Annuler
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
