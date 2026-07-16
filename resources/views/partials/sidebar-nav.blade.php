@php
    $user = auth()->user();
    $linkClass = function (bool $active) {
        $base = 'block px-4 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150';
        return $active
            ? $base . ' bg-secondary text-vanilla'
            : $base . ' text-vanilla/90 hover:bg-secondary hover:text-vanilla';
    };

    $sectionTitle = 'px-4 pt-5 pb-2 text-xs font-semibold uppercase tracking-wider text-vanilla/50';

    if ($user->isAdmin()) {
        $groups = [
            'Général' => [
                ['label' => 'Tableau de bord', 'route' => 'admin.dashboard', 'match' => ['admin.dashboard']],
                ['label' => 'Mon profil', 'route' => 'profile.show', 'match' => ['profile.show']],
            ],
            'Pédagogie' => [
                ['label' => 'Utilisateurs', 'route' => 'admin.users', 'match' => ['admin.users*']],
                ['label' => 'Filières', 'route' => 'admin.filieres', 'match' => ['admin.filieres*']],
                ['label' => 'Classes', 'route' => 'admin.classes', 'match' => ['admin.classes*']],
                ['label' => 'Matières', 'route' => 'admin.matieres', 'match' => ['admin.matieres*']],
                ['label' => 'Emplois du temps', 'route' => 'admin.emplois-du-temps', 'match' => ['admin.emplois-du-temps*']],
                ['label' => 'Notes étudiants', 'route' => 'admin.notes-etudiants', 'match' => ['admin.notes*']],
                ['label' => 'Notes structurées', 'route' => 'admin.structured-notes', 'match' => ['admin.structured-notes']],
                ['label' => 'Présences', 'route' => 'admin.presences', 'match' => ['admin.presences*']],
            ],
            'Évaluation' => [
                ['label' => 'Clôture de semestre', 'route' => 'admin.cloture-semestre.index', 'match' => ['admin.cloture-semestre.*']],
                ['label' => 'Bulletins', 'route' => 'admin.bulletins.index', 'match' => ['admin.bulletins.*']],
                ['label' => 'Notes d\'examen', 'route' => 'admin.exam-notes', 'match' => ['admin.exam-notes']],
            ],
            'Administration' => [
                ['label' => 'Années scolaires', 'route' => 'admin.annees-scolaires', 'match' => ['admin.annees-scolaires', 'admin.annees-scolaires.*']],
                ['label' => 'Archives académiques', 'route' => 'admin.annees-scolaires.archives', 'match' => ['admin.annees-scolaires.archives']],
                ['label' => 'Annonces', 'route' => 'admin.annonces', 'match' => ['admin.annonces*']],
                ['label' => 'Recuva Password', 'route' => 'admin.recuva-password.index', 'match' => ['admin.recuva-password.*']],
            ],
        ];
    } elseif ($user->isProfesseur()) {
        $groups = [
            'Général' => [
                ['label' => 'Tableau de bord', 'route' => 'professeur.dashboard', 'match' => ['professeur.dashboard']],
                ['label' => 'Mon profil', 'route' => 'profile.show', 'match' => ['profile.show']],
            ],
            'Enseignement' => [
                ['label' => 'Saisir les notes', 'route' => 'professeur.notes', 'match' => ['professeur.notes']],
                ['label' => 'Consulter les notes', 'route' => 'professeur.structured-notes', 'match' => ['professeur.structured-notes']],
                ['label' => 'Présences', 'route' => 'professeur.presences', 'match' => ['professeur.presences']],
                ['label' => 'Emploi du temps', 'route' => 'professeur.emploi-du-temps', 'match' => ['professeur.emploi-du-temps']],
                ['label' => 'Supports de cours', 'route' => 'professeur.course-materials.index', 'match' => ['professeur.course-materials.*']],
            ],
        ];
    } else {
        $groups = [
            'Général' => [
                ['label' => 'Tableau de bord', 'route' => 'etudiant.dashboard', 'match' => ['etudiant.dashboard']],
                ['label' => 'Mon profil', 'route' => 'profile.show', 'match' => ['profile.show']],
            ],
            'Scolarité' => [
                ['label' => 'Mes notes', 'route' => 'etudiant.notes', 'match' => ['etudiant.notes']],
                ['label' => 'Mes bulletins', 'route' => 'etudiant.bulletins', 'match' => ['etudiant.bulletins', 'etudiant.bulletins.*']],
                ['label' => 'Historique académique', 'route' => 'etudiant.historique', 'match' => ['etudiant.historique']],
                ['label' => 'Emploi du temps', 'route' => 'etudiant.emploi-du-temps', 'match' => ['etudiant.emploi-du-temps']],
                ['label' => 'Présences', 'route' => 'etudiant.presences', 'match' => ['etudiant.presences']],
                ['label' => 'Supports de cours', 'route' => 'etudiant.course-materials.index', 'match' => ['etudiant.course-materials.*']],
            ],
        ];
    }
@endphp

<nav class="flex-1 overflow-y-auto py-2" aria-label="Navigation principale">
    @foreach($groups as $title => $links)
        <p class="{{ $sectionTitle }}">{{ $title }}</p>
        <ul class="space-y-1 px-2">
            @foreach($links as $item)
                @php($active = request()->routeIs($item['match']))
                <li>
                    <a href="{{ route($item['route']) }}" class="{{ $linkClass($active) }}" @if($active) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endforeach
</nav>
