@extends('layouts.app')

@section('title', 'Modifier une année scolaire')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Modifier une année scolaire</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('admin.annees-scolaires.update', $anneeScolaire) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="libelle">Libellé</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="libelle" type="text" name="libelle" value="{{ $anneeScolaire->libelle }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="date_debut">Date de début</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="date_debut" type="date" name="date_debut" value="{{ $anneeScolaire->date_debut->format('Y-m-d') }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="date_fin">Date de fin</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="date_fin" type="date" name="date_fin" value="{{ $anneeScolaire->date_fin->format('Y-m-d') }}" required>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="actif" class="mr-2" {{ $anneeScolaire->actif ? 'checked' : '' }}>
                        <span class="text-gray-700 text-sm font-bold">Actif</span>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.annees-scolaires') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">Annuler</a>
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection
