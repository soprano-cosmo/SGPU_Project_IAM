@extends('layouts.app')

@section('title', 'Supports de cours')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Supports de cours</h1>

        @if($courseMaterials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($courseMaterials as $material)
                    <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $material->title }}</h3>
                        <p class="text-gray-600 text-sm mb-2">
                            <span class="font-semibold">{{ $material->subject->libelle }}</span> - {{ $material->classe->libelle }}
                        </p>
                        <p class="text-gray-500 text-sm mb-4">
                            Par {{ $material->professor->name }} · {{ \Carbon\Carbon::parse($material->created_at)->translatedFormat('d/m/Y') }}
                        </p>
                        @if($material->comment)
                            <p class="text-gray-600 mb-4">{{ $material->comment }}</p>
                        @endif
                        <div class="flex items-center">
                            @if($material->type === 'file')
                                <a href="{{ route('course-materials.download', $material) }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Télécharger le fichier
                                </a>
                            @else
                                <a href="{{ $material->link_url }}" target="_blank" class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    Ouvrir le lien
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500 text-lg">Aucun support de cours disponible pour le moment.</p>
            </div>
        @endif
    </div>
@endsection
