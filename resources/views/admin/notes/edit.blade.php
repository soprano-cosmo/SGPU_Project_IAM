@extends('layouts.app')

@section('title', 'Modifier la note')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Modifier la note</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('admin.notes.update', $note) }}">
                @csrf
                @method('PUT')

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-semibold text-blue-800 mb-3">Informations de la note</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="text-xs text-gray-500">Étudiant</span>
                            <p class="font-semibold text-gray-800">{{ $note->etudiant->name }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Classe</span>
                            <p class="font-semibold text-gray-800">{{ $note->etudiant->classe ? $note->etudiant->classe->libelle : 'Aucune' }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Matière</span>
                            <p class="font-semibold text-gray-800">{{ $note->matiere->libelle }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Niveau Licence</span>
                            <p class="font-semibold text-gray-800">{{ $note->niveau_licence }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Professeur</span>
                            <p class="font-semibold text-gray-800">{{ $note->professeur ? $note->professeur->name : 'Aucun' }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Type de note</label>
                        <select name="type" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            <option value="interrogation" {{ $note->type === 'interrogation' ? 'selected' : '' }}>Interrogation</option>
                            <option value="devoir" {{ $note->type === 'devoir' ? 'selected' : '' }}>Devoir</option>
                            <option value="semestre" {{ $note->type === 'semestre' ? 'selected' : '' }}>Semestre</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Semestre</label>
                        <select name="semestre" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @php
                                $allowedSemestres = match($note->niveau_licence) {
                                    'L1' => [1, 2],
                                    'L2' => [3, 4],
                                    'L3' => [5, 6],
                                    default => []
                                };
                            @endphp
                            @foreach($allowedSemestres as $semestreNum)
                                <option value="{{ $semestreNum }}" {{ $note->semestre === $semestreNum ? 'selected' : '' }}>Semestre {{ $semestreNum }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Note (0 - 20)</label>
                        <input type="number" step="0.01" min="0" max="20" name="valeur" value="{{ $note->valeur }}" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Commentaire (optionnel)</label>
                        <textarea name="commentaire" rows="3" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ $note->commentaire }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex gap-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Mettre à jour la note
                    </button>
                    <a href="{{ route('admin.notes-etudiants') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
