@extends('layouts.app')

@section('title', 'Supports de cours')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Supports de cours</h1>

        @if(!$courseMaterials->count())
            <div class="bg-white p-12 rounded-lg shadow text-center">
                <p class="text-gray-500 text-lg">Aucun support de cours disponible pour le moment.</p>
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
                                    <span>Professeur : {{ $courseMaterial->professor?->name ?? 'Non spécifié' }}</span>
                                    <span>{{ $courseMaterial->created_at->translatedFormat('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                @if($courseMaterial->type === 'file')
                                    <a href="{{ route('course-materials.download', $courseMaterial) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold">
                                        Télécharger
                                    </a>
                                @else
                                    <a href="{{ $courseMaterial->link_url }}" target="_blank" rel="noopener noreferrer" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold">
                                        Ouvrir le lien
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
