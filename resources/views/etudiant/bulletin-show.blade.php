@extends('layouts.app')

@section('title', 'Bulletin — S' . $bulletin->semestre)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="no-print mb-6 flex justify-end">
        <button type="button" onclick="window.print()"
                class="px-4 py-2 bg-primary hover:bg-primary-dark text-accent font-semibold rounded-lg transition text-sm">
            Imprimer / Télécharger PDF
        </button>
    </div>

    <div class="bg-white shadow-lg border border-primary/10 rounded-xl p-6 sm:p-10 print:shadow-none print:border-none print:rounded-none print:p-0">
        @include('components.bulletin-officiel', [
            'bulletin' => $bulletin,
            'lignes' => $lignes,
            'identite' => $identite,
        ])
    </div>
</div>
@endsection
