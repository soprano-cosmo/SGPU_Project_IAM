@extends('layouts.app')

@section('title', 'Annonces')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Annonces</h1>
            <a href="{{ route('admin.annonces.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Ajouter une annonce</a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            @if($annonces->isEmpty())
                <p class="text-gray-500">Aucune annonce pour le moment.</p>
            @else
                <div class="space-y-6">
                    @foreach($annonces as $annonce)
                        <div class="border-b pb-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-xl font-semibold">{{ $annonce->titre }}</h3>
                                    <p class="text-gray-600 text-sm">Par {{ $annonce->user->name }} le {{ $annonce->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.annonces.edit', $annonce) }}" class="text-blue-600 hover:text-blue-900">Modifier</a>
                                    <form action="{{ route('admin.annonces.destroy', $annonce) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce?')">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                            <p class="text-gray-700 mt-2">{{ $annonce->description }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
