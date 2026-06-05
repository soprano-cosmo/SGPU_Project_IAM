@extends('layouts.app')

@section('title', 'Gestion des présences')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Historique des présences</h1>

        <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($presences as $presence)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($presence->date)->translatedFormat('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $presence->classe->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $presence->classe->niveau_licence }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $presence->matiere->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $presence->etudiant->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $presence->professeur->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($presence->statut === 'present')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Présent</span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Absent</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('admin.presences.edit', $presence) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Modifier</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $presences->links() }}
        </div>
    </div>
@endsection