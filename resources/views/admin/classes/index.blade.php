@extends('layouts.app')

@section('title', 'Classes')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Classes</h1>
            <a href="{{ route('admin.classes.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Ajouter une classe</a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Libellé</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Filière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau Licence</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($classes as $classe)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $classe->code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $classe->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $classe->filiere->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $classe->niveau }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $classe->niveau_licence }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.classes.edit', $classe) }}" class="text-blue-600 hover:text-blue-900 mr-2">Modifier</a>
                                <form action="{{ route('admin.classes.destroy', $classe) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette classe?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
