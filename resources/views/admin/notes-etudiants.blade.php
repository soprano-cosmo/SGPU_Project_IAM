@extends('layouts.app')

@section('title', 'Notes des étudiants')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Notes des étudiants</h1>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($etudiants as $etudiant)
                        @foreach($etudiant->notesAsEtudiant as $note)
                            <tr class="{{ $note->valeur < 10 ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">{{ $etudiant->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $etudiant->classe ? $etudiant->classe->libelle : 'Aucune' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->niveau_licence ?? $etudiant->niveau_licence ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->matiere->libelle }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold {{ $note->valeur < 10 ? 'text-red-600' : 'text-green-600' }}">{{ $note->valeur }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($note->type) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->professeur ? $note->professeur->name : 'Aucun' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
