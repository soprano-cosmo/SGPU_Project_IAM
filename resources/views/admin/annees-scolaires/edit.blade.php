@extends('layouts.app')

@section('title', 'Modifier année scolaire')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Modifier — {{ $anneeScolaire->libelle }}</h1>
        @if($anneeScolaire->actif)
            <p class="mt-2 text-sm text-green-700 font-semibold">Cette année est active. Le statut d'activation ne peut être modifié ici (utilisez la transition).</p>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.annees-scolaires.update', $anneeScolaire) }}"
          class="bg-white border border-primary/10 rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-primary mb-2">Libellé</label>
            <input type="text" name="libelle" value="{{ old('libelle', $anneeScolaire->libelle) }}" required
                   class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
            @error('libelle') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-primary mb-2">Date de début</label>
                <input type="date" name="date_debut" value="{{ old('date_debut', $anneeScolaire->date_debut->format('Y-m-d')) }}" required
                       class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-primary mb-2">Date de fin</label>
                <input type="date" name="date_fin" value="{{ old('date_fin', $anneeScolaire->date_fin->format('Y-m-d')) }}" required
                       class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-lg transition">
                Enregistrer
            </button>
            <a href="{{ route('admin.annees-scolaires') }}" class="px-5 py-2.5 bg-accent hover:bg-accent-dark text-primary font-semibold rounded-lg transition">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
