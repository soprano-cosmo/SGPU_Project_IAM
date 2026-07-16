@extends('layouts.app')

@section('title', 'Supports de cours')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold">Mes supports de cours</h1>
            <a href="{{ route('professeur.course-materials.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold">
                Ajouter un support
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-8">
                {{ session('success') }}
            </div>
        @endif

        @if($courseMaterials->isEmpty())
            <div class="bg-white p-12 rounded-lg shadow text-center">
                <p class="text-gray-500 text-lg">Aucun support de cours pour le moment.</p>
            </div>
        @else
            <div class="space-y-4">
                        @foreach($courseMaterials as $courseMaterial)
                            <div class="bg-white p-6 rounded-lg shadow">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold mb-2">{{ $courseMaterial->title }}</h3>
                                        @if($courseMaterial->comment)
                                            <p class="text-gray-600 mb-2">{{ $courseMaterial->comment }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                            <span>Classe : {{ $courseMaterial->classe?->libelle ?? 'Non spécifiée' }}</span>
                                            <span>Matière : {{ $courseMaterial->subject?->libelle ?? 'Non spécifiée' }}</span>
                                            <span>{{ $courseMaterial->created_at->translatedFormat('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex flex-col sm:flex-row gap-2">
                                        @if($courseMaterial->type === 'file')
                                            <a href="{{ route('course-materials.download', $courseMaterial) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold">
                                                Télécharger
                                            </a>
                                        @else
                                            <a href="{{ $courseMaterial->link_url }}" target="_blank" rel="noopener noreferrer" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold">
                                                Ouvrir le lien
                                            </a>
                                        @endif

                                        {{-- Edit and delete buttons only for owner or admin --}}
                                        @if(auth()->check() && (auth()->id() === $courseMaterial->professor_id || auth()->user()->isAdmin()))
                                            <a href="{{ route('professeur.course-materials.edit', $courseMaterial) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold">
                                                Modifier
                                            </a>
                                            <form action="{{ route('professeur.course-materials.destroy', $courseMaterial) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce support de cours ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold">
                                                    Supprimer
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
        @endif
    </div>
@endsection
