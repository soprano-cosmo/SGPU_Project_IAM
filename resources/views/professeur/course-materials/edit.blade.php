@extends('layouts.app')

@section('title', 'Modifier un support de cours')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-primary">Modifier un support de cours</h1>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-8">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-8">
                <strong>Oups !</strong> Il y a des problèmes avec vos données :<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white p-8 rounded-lg shadow">
            <form method="POST" action="{{ route('professeur.course-materials.update', $courseMaterial) }}" enctype="multipart/form-data" id="course-material-form">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                        Titre
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $courseMaterial->title) }}"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('title') border-red-500 @enderror"
                           required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="assignment">
                        Classe & Matière
                    </label>
                    <select id="assignment" name="assignment" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('assignment_classe_id') border-red-500 @enderror" required>
                        <option value="">Sélectionnez une combinaison</option>
                        @foreach($assignments as $assignment)
                            <option value="{{ $assignment->classe_id }}|{{ $assignment->matiere_id }}"
                                    data-classe-id="{{ $assignment->classe_id }}"
                                    data-matiere-id="{{ $assignment->matiere_id }}"
                                {{ (old('assignment_classe_id', $courseMaterial->class_id) == $assignment->classe_id && old('assignment_matiere_id', $courseMaterial->subject_id) == $assignment->matiere_id) ? 'selected' : '' }}
                            >
                                {{ $assignment->classe_libelle }} ({{ $assignment->classe_niveau }}) - {{ $assignment->matiere_libelle }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" id="assignment_classe_id" name="assignment_classe_id" value="{{ old('assignment_classe_id', $courseMaterial->class_id) }}">
                    <input type="hidden" id="assignment_matiere_id" name="assignment_matiere_id" value="{{ old('assignment_matiere_id', $courseMaterial->subject_id) }}">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="type">
                        Type de support
                    </label>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" id="type-file" name="type" value="file" class="w-4 h-4" {{ old('type', $courseMaterial->type) === 'file' ? 'checked' : '' }}>
                            <span class="text-gray-700">Fichier</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" id="type-link" name="type" value="link" class="w-4 h-4" {{ old('type', $courseMaterial->type) === 'link' ? 'checked' : '' }}>
                            <span class="text-gray-700">Lien</span>
                        </label>
                    </div>
                </div>

                <div id="file-section" class="mb-6 {{ old('type', $courseMaterial->type) === 'link' ? 'hidden' : '' }}">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="file">
                        Fichier (PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, MP4, AVI, MOV - max 20 Mo)
                    </label>
                    @if($courseMaterial->type === 'file' && $courseMaterial->file_path)
                        <p class="text-sm text-gray-500 mb-2">Fichier actuel : {{ basename($courseMaterial->file_path) }}</p>
                    @endif
                    <input type="file" id="file" name="file"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('file') border-red-500 @enderror"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.mp4,.avi,.mov">
                </div>

                <div id="link-section" class="mb-6 {{ old('type', $courseMaterial->type) === 'file' ? 'hidden' : '' }}">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="link_url">
                        Lien URL
                    </label>
                    <input type="url" id="link_url" name="link_url" value="{{ old('link_url', $courseMaterial->link_url) }}"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('link_url') border-red-500 @enderror"
                           placeholder="https://...">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="comment">
                        Commentaire (optionnel)
                    </label>
                    <textarea id="comment" name="comment" rows="3"
                              class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('comment', $courseMaterial->comment) }}</textarea>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('professeur.course-materials.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition">
                        Annuler
                    </a>
                    <button type="submit" class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-semibold transition">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>

        <script>
            // Toggle file/link sections based on type selection
            const typeFile = document.getElementById('type-file');
            const typeLink = document.getElementById('type-link');
            const fileSection = document.getElementById('file-section');
            const linkSection = document.getElementById('link-section');

            function updateTypeSections() {
                if (typeFile.checked) {
                    fileSection.classList.remove('hidden');
                    linkSection.classList.add('hidden');
                } else {
                    fileSection.classList.add('hidden');
                    linkSection.classList.remove('hidden');
                }
            }

            typeFile.addEventListener('change', updateTypeSections);
            typeLink.addEventListener('change', updateTypeSections);
            updateTypeSections();

            // Update hidden fields when assignment is selected
            const assignmentSelect = document.getElementById('assignment');
            const assignmentClasseId = document.getElementById('assignment_classe_id');
            const assignmentMatiereId = document.getElementById('assignment_matiere_id');

            function updateAssignmentFields() {
                if (assignmentSelect.value) {
                    const [classeId, matiereId] = assignmentSelect.value.split('|');
                    assignmentClasseId.value = classeId;
                    assignmentMatiereId.value = matiereId;
                } else {
                    assignmentClasseId.value = '';
                    assignmentMatiereId.value = '';
                }
            }

            assignmentSelect.addEventListener('change', updateAssignmentFields);
            // Initialize on page load
            updateAssignmentFields();
        </script>
    </div>
@endsection
