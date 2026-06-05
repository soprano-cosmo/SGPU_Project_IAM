@extends('layouts.app')

@section('title', 'Modifier une matière')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Modifier une matière</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('admin.matieres.update', $matiere) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="filiere_id">Filière</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="filiere_id" name="filiere_id" required>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}" {{ $matiere->filiere_id == $filiere->id ? 'selected' : '' }}>{{ $filiere->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="code">Code</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="code" type="text" name="code" value="{{ $matiere->code }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="libelle">Libellé</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="libelle" type="text" name="libelle" value="{{ $matiere->libelle }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="coefficient">Coefficient</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="coefficient" type="number" name="coefficient" value="{{ $matiere->coefficient }}" required min="1">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="niveau_licence">Niveau Licence</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="niveau_licence" name="niveau_licence" required>
                        <option value="">Sélectionner un niveau</option>
                        <option value="L1" {{ (old('niveau_licence') ?? $matiere->niveau_licence) == 'L1' ? 'selected' : '' }}>L1</option>
                        <option value="L2" {{ (old('niveau_licence') ?? $matiere->niveau_licence) == 'L2' ? 'selected' : '' }}>L2</option>
                        <option value="L3" {{ (old('niveau_licence') ?? $matiere->niveau_licence) == 'L3' ? 'selected' : '' }}>L3</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="professeur_id">Professeur</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="professeur_id" name="professeur_id" required>
                        <option value="">Sélectionner un professeur</option>
                        @foreach($professeursDisponibles as $prof)
                            <option value="{{ $prof->id }}" {{ (old('professeur_id') ?? $matiere->professeur_id) == $prof->id ? 'selected' : '' }}>{{ $prof->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.matieres') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">Annuler</a>
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection
