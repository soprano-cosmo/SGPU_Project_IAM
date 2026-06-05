@extends('layouts.app')

@section('title', 'Mes notes')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Mes notes</h1>

        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Moyennes par matière</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($moyenneParMatiere as $item)
                    <div class="border rounded-lg p-4">
                        <h3 class="font-semibold">{{ $item['matiere']->libelle }}</h3>
                        <p class="text-2xl font-bold {{ $item['moyenne'] < 10 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($item['moyenne'], 2) }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Toutes les notes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($notes as $note)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->matiere->libelle }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="{{ $note->valeur < 10 ? 'text-red-600 font-bold' : 'text-green-600 font-bold' }}">
                                        {{ $note->valeur }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->type }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->professeur->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $note->commentaire }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
