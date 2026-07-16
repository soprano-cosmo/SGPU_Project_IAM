@extends('layouts.app')

@section('title', 'Bulletin — ' . $bulletin->etudiant->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="no-print mb-6 flex justify-end">
        <button type="button" onclick="window.print()"
                class="px-4 py-2 bg-primary hover:bg-primary-dark text-accent font-semibold rounded-lg transition text-sm">
            Imprimer le bulletin
        </button>
    </div>

    @if(session('success'))
        <div class="no-print mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow-lg border border-primary/10 rounded-xl p-6 sm:p-10 print:shadow-none print:border-none print:rounded-none print:p-0">
        @include('components.bulletin-officiel', [
            'bulletin' => $bulletin,
            'lignes' => $lignes,
            'identite' => $identite,
        ])
    </div>

    <div class="no-print mt-8 bg-white border border-primary/10 rounded-xl p-5">
        <h2 class="font-bold text-primary mb-3">Modifier l'appréciation globale</h2>
        <form method="POST" action="{{ route('admin.bulletins.appreciation', $bulletin) }}">
            @csrf
            @method('PUT')
            <textarea name="appreciation" rows="3"
                      class="w-full border-2 border-secondary/30 rounded-lg px-3 py-2 text-primary focus:border-secondary focus:outline-none"
                      placeholder="Appréciation de l'administration…">{{ old('appreciation', $bulletin->appreciation) }}</textarea>
            <button type="submit" class="mt-3 px-4 py-2 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-lg transition text-sm">
                Enregistrer
            </button>
        </form>
    </div>
</div>
@endsection
