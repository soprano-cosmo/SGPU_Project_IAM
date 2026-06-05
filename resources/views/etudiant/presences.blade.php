@extends('layouts.app')

@section('title', 'Mes Présences')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Mes Présences</h1>

        @php
            $total = $presences->count();
            $presents = $presences->where('statut', 'present')->count();
            $absents = $presences->where('statut', 'absent')->count();
            $tauxPresence = $total > 0 ? round(($presents / $total) * 100, 1) : 0;
        @endphp

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-gray-500 text-sm font-semibold mb-2">Total</div>
                <div class="text-3xl font-bold text-gray-800">{{ $total }}</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-gray-500 text-sm font-semibold mb-2">Présences</div>
                <div class="text-3xl font-bold text-green-600">{{ $presents }}</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-gray-500 text-sm font-semibold mb-2">Taux de présence</div>
                <div class="text-3xl font-bold text-blue-600">{{ $tauxPresence }}%</div>
            </div>
        </div>

        @if($total > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($presences as $presence)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($presence->date)->translatedFormat('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $presence->classe->libelle }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $presence->classe->niveau_licence }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $presence->matiere->libelle }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $presence->professeur->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full {{ $presence->statut === 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $presence->statut === 'present' ? 'Présent' : 'Absent' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-500 text-lg">Aucune présence enregistrée pour le moment.</p>
            </div>
        @endif
    </div>
@endsection
