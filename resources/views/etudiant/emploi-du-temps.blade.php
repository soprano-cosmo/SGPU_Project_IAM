@extends('layouts.app')

@section('title', 'Mon Emploi du Temps')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Mon Emploi du Temps</h1>

        @if(empty($emploisParJour))
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-gray-600">Vous n'êtes pas affecté à une classe.</p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($jours as $jour)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $jour }}</td>
                                <td class="px-6 py-4">
                                    @if($emploisParJour[$jour]->count() > 0)
                                        <div class="space-y-3">
                                            @foreach($emploisParJour[$jour] as $emploi)
                                                <div class="bg-blue-50 border border-blue-200 p-3 rounded-lg">
                                                    <div class="font-bold text-blue-800">{{ $emploi->matiere->libelle }}</div>
                                                    <div class="text-sm text-gray-600">
                                                        Prof: {{ $emploi->professeur->name }} | {{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}
                                                        @if($emploi->salle)
                                                            | Salle: {{ $emploi->salle }}
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400">Aucun cours</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
