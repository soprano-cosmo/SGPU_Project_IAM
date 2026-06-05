@extends('layouts.app')

@section('title', 'Ajouter un support de cours')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8">Ajouter un support de cours</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('professeur.course-materials.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="assignment_classe_id">
                        Classe & Matière
                    </label>
                    <select id="assignment_classe_id" name="assignment_classe_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="">Sélectionnez une classe...</option>
                        @foreach($assignments as $assignment)
                            <option value="{{ $assignment->classe_id }}" data-matiere-id="{{ $assignment->matiere_id }}">
                                {{ $assignment->classe_libelle }} - {{ $assignment->matiere_libelle }} ({{ $assignment->classe_niveau }})
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="assignment_matiere_id" id="assignment_matiere_id">
                    @error('assignment_classe_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                        Titre
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="comment">
                        Commentaire (optionnel)
                    </label>
                    <textarea id="comment" name="comment" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('comment') }}</textarea>
                    @error('comment')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="type">
                        Type de support
                    </label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="type" value="file" class="mr-2" {{ old('type') === 'file' ? 'checked' : '' }}>
                            <span class="text-gray-700">Fichier</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="type" value="link" class="mr-2" {{ old('type') === 'link' ? 'checked' : '' }}>
                            <span class="text-gray-700">Lien (URL)</span>
                        </label>
                    </div>
                    @error('type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="file-container" class="mb-4 hidden">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="file">
                        Fichier
                    </label>
                    <input type="file" id="file" name="file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <p class="text-gray-500 text-xs mt-1">Formats acceptés: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, MP4, AVI, MOV (max 20Mo)</p>
                    @error('file')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="link-container" class="mb-4 hidden">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="link_url">
                        Lien (URL)
                    </label>
                    <input type="url" id="link_url" name="link_url" value="{{ old('link_url') }}" placeholder="https://..." class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('link_url')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('professeur.course-materials.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">
                        Annuler
                    </a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                        Ajouter le support
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const assignmentSelect = document.getElementById('assignment_classe_id');
        const matiereInput = document.getElementById('assignment_matiere_id');
        const typeInputs = document.querySelectorAll('input[name="type"]');
        const fileContainer = document.getElementById('file-container');
        const linkContainer = document.getElementById('link-container');

        // Update matiere_id when assignment changes
        assignmentSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            matiereInput.value = selectedOption.dataset.matiereId || '';
        });

        // Show/hide containers based on type
        function updateTypeContainers() {
            const selectedType = document.querySelector('input[name="type"]:checked');
            if (selectedType) {
                if (selectedType.value === 'file') {
                    fileContainer.classList.remove('hidden');
                    linkContainer.classList.add('hidden');
                } else {
                    fileContainer.classList.add('hidden');
                    linkContainer.classList.remove('hidden');
                }
            }
        }

        typeInputs.forEach(input => input.addEventListener('change', updateTypeContainers));
        updateTypeContainers(); // Run on page load
    </script>
@endsection
