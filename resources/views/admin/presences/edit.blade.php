@extends('layouts.app')

@section('title', 'Modifier la présence')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Modifier la présence</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <!-- Informations de la présence -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="text-sm font-semibold text-blue-800 mb-2">Informations</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-gray-500">Date</span>
                        <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($presence->date)->translatedFormat('d/m/Y') }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Classe</span>
                        <p class="font-semibold text-gray-800">{{ $presence->classe->libelle }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Matière</span>
                        <p class="font-semibold text-gray-800">{{ $presence->matiere->libelle }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Étudiant</span>
                        <p class="font-semibold text-gray-800">{{ $presence->etudiant->name }}</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.presences.update', $presence) }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Statut</label>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="statut" value="present" class="w-6 h-6 text-green-600" {{ $presence->statut === 'present' ? 'checked' : '' }}>
                            <span class="font-semibold text-green-700 text-lg">Présent</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="statut" value="absent" class="w-6 h-6 text-red-600" {{ $presence->statut === 'absent' ? 'checked' : '' }}>
                            <span class="font-semibold text-red-700 text-lg">Absent</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('admin.presences') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition">Annuler</a>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection