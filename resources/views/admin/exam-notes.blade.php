@extends('layouts.app')

@section('title', 'Notes d\'examen des étudiants')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-primary">Notes d'examen des étudiants</h1>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-8">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semestre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note d'examen</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($examNotes as $note)
                        <tr class="{{ $note->valeur < 10 ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-purple-600">Semestre {{ $note->semestre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $note->etudiant->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $note->etudiant->classe ? $note->etudiant->classe->libelle : 'Aucune' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $note->niveau_licence }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $note->matiere->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-lg {{ $note->valeur < 10 ? 'text-red-600' : 'text-green-600' }}">{{ $note->valeur }}/20</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $note->professeur ? $note->professeur->name : 'Aucun' }}</td>
                        </tr>
                    @endforeach
                    @if($examNotes->isEmpty())
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                Aucune note d'examen n'a été trouvée.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
