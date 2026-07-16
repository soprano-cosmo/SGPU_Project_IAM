@extends('layouts.app')

@section('title', 'Mes notes')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary mb-2">Mes notes</h1>
        <p class="text-primary/70 mb-8">Uniquement les matières enseignées dans votre classe.</p>

        <div class="bg-white p-6 rounded-xl shadow border border-primary/10 mb-8">
            <h2 class="text-xl font-bold text-primary mb-4">Moyennes par matière</h2>
            @if(empty($moyenneParMatiere))
                <p class="text-primary/50">Aucune note enregistrée pour le moment.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($moyenneParMatiere as $item)
                        <div class="border border-secondary/30 rounded-lg p-4 bg-accent/30">
                            <h3 class="font-semibold text-primary">{{ $item['matiere']->libelle }}</h3>
                            <p class="text-2xl font-bold {{ $item['moyenne'] < 10 ? 'text-red-700' : 'text-green-700' }}">
                                {{ number_format($item['moyenne'], 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow border border-primary/10">
            <h2 class="text-xl font-bold text-primary mb-4">Toutes les notes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-primary text-accent">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Matière</th>
                            <th class="px-4 py-3 text-left font-semibold">Note</th>
                            <th class="px-4 py-3 text-left font-semibold">Type</th>
                            <th class="px-4 py-3 text-left font-semibold">Professeur</th>
                            <th class="px-4 py-3 text-left font-semibold">Commentaire</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary/10">
                        @forelse($notes as $note)
                            <tr class="{{ $loop->even ? 'bg-accent/20' : '' }}">
                                <td class="px-4 py-3 text-primary font-medium">{{ $note->matiere->libelle }}</td>
                                <td class="px-4 py-3 font-bold {{ $note->valeur < 10 ? 'text-red-700' : 'text-green-700' }}">
                                    {{ $note->valeur }}
                                </td>
                                <td class="px-4 py-3 text-primary/80">{{ $note->type }}</td>
                                <td class="px-4 py-3 text-primary/80">{{ $note->professeur?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-primary/70">{{ $note->commentaire }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-primary/50">Aucune note disponible.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
