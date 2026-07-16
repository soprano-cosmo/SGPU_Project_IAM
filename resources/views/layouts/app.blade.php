<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Study Space</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-accent min-h-screen">
    @auth
        <!-- Backdrop -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out"></div>
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed left-0 top-0 h-full w-72 bg-primary z-50 transition-transform duration-300 ease-in-out -translate-x-full shadow-2xl">
            <div class="p-6 border-b border-primary-dark">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-vanilla rounded-full flex items-center justify-center shadow-lg">
                        <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <div>
                        <h2 class="text-xl font-extrabold text-vanilla">Study Space</h2>
                        <p class="text-xs text-vanilla/70">SGPU System</p>
                    </div>
                </div>
            </div>
            
            <nav class="p-4 flex flex-col gap-2 overflow-y-auto" style="max-height: calc(100vh - 220px);">
                <!-- Admin Links -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Gestion Académique -->
                    <div class="mt-2 mb-1">
                        <span class="text-xs font-semibold uppercase tracking-widest text-vanilla/60 px-2">Gestion Académique</span>
                    </div>
                    <a href="{{ route('admin.filieres') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.filieres') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span>Filières</span>
                    </a>
                    <a href="{{ route('admin.classes') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.classes') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>Classes</span>
                    </a>
                    <a href="{{ route('admin.matieres') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.matieres') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13c-1.168.776-2.754 1.253-4.25 1.253-2.21 0-4.013-1.077-4.75-2.573v-.648c-1.057-.892-2-1.885-2-3.777s.943-2.885-2-3.777v-.648C3.737 3.324 5.54 2.25 7.75 2.25c1.496 0 3.082.477 4.25 1.253m7-3.5C20.46 2.727 22.263 3.804 23 5.303v.648c1.057.892 2 1.885 2 3.777s-.943 2.885-2 3.777v.648c-.737 1.496-2.54 2.573-4.75 2.573-1.496 0-3.082-.477-4.25-1.253"></path></svg>
                        <span>Matières</span>
                    </a>
                    <a href="{{ route('admin.emplois-du-temps') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.emplois-du-temps') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>Emplois du temps</span>
                    </a>
                    <a href="{{ route('admin.annonces') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.annonces') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11 12h1m8-9h-9h15.414-2.828z"></path></svg>
                        <span>Annonces</span>
                    </a>

                    <!-- Évaluations & Bulletins -->
                    <div class="mt-4 mb-1">
                        <span class="text-xs font-semibold uppercase tracking-widest text-vanilla/60 px-2">Évaluations & Bulletins</span>
                    </div>
                    <a href="{{ route('admin.notes-etudiants') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.notes-etudiants') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h12m2.5-4.5a6.5 6.5 0 01-9.894 6.5a6.5 6.5 0 119.8-6.5z"></path></svg>
                        <span>Notes étudiants</span>
                    </a>
                    <a href="{{ route('admin.presences') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.presences') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 2 2m-2 4a4 4 0 118 0 4 4 0 01-8 0zM12 14a2 2 0 118 0 2 2 0 01-8 0zM5 21h14M12 17a5 5 0 00-5-5H7a5 5 0 00-5 5v2z"></path></svg>
                        <span>Présences</span>
                    </a>
                    <a href="{{ route('admin.cloture-semestre.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.cloture-semestre.index') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426-1.756-2.924-1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Clôture Semestre</span>
                    </a>
                    <a href="{{ route('admin.bulletins.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.bulletins.index') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h12m2.5-4.5a6.5 6.5 0 01-9.894 6.5a6.5 6.5 0 119.8-6.5z"></path></svg>
                        <span>Bulletins</span>
                    </a>

                    <!-- Paramètres & Sécurité -->
                    <div class="mt-4 mb-1">
                        <span class="text-xs font-semibold uppercase tracking-widest text-vanilla/60 px-2">Paramètres & Sécurité</span>
                    </div>
                    <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.users') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>Gérer les Utilisateurs</span>
                    </a>
                    <a href="{{ route('admin.annees-scolaires') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.annees-scolaires') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Années scolaires</span>
                    </a>
                    <a href="{{ route('admin.recuva-password.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('admin.recuva-password.index') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m6 0a2 2 0 012 2m-4 2v-1a2 2 0 002-2v-1"></path></svg>
                        <span>Recuva Password</span>
                    </a>
                @endif
                
                <!-- Professeur Links -->
                @if(auth()->user()->isProfesseur())
                    <a href="{{ route('professeur.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('professeur.dashboard') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('professeur.notes') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('professeur.notes') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h12m2.5-4.5a6.5 6.5 0 01-9.894 6.5a6.5 6.5 0 119.8-6.5z"></path></svg>
                        <span>Saisir/Voir les Notes</span>
                    </a>
                    <a href="{{ route('professeur.presences') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('professeur.presences') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 2 2m-2 4a4 4 0 118 0 4 4 0 01-8 0zM12 14a2 2 0 118 0 2 2 0 01-8 0zM5 21h14M12 17a5 5 0 00-5-5H7a5 5 0 00-5 5v2z"></path></svg>
                        <span>Gérer les Présences</span>
                    </a>
                    <a href="{{ route('professeur.emploi-du-temps') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('professeur.emploi-du-temps') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>Mon Emploi du Temps</span>
                    </a>
                    <a href="{{ route('professeur.structured-notes') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('professeur.structured-notes') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span>Mes Classes / Matières</span>
                    </a>
                @endif
                
                <!-- Etudiant Links -->
                @if(auth()->user()->isEtudiant())
                    <a href="{{ route('etudiant.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('etudiant.dashboard') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('etudiant.notes') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('etudiant.notes') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h12m2.5-4.5a6.5 6.5 0 01-9.894 6.5a6.5 6.5 0 119.8-6.5z"></path></svg>
                        <span>Consulter mes Notes</span>
                    </a>
                    <a href="{{ route('etudiant.bulletins') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('etudiant.bulletins') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h12m2.5-4.5a6.5 6.5 0 01-9.894 6.5a6.5 6.5 0 119.8-6.5z"></path></svg>
                        <span>Mes Bulletins</span>
                    </a>
                    <a href="{{ route('etudiant.historique') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('etudiant.historique') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span>Historique Académique</span>
                    </a>
                    <a href="{{ route('etudiant.emploi-du-temps') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('etudiant.emploi-du-temps') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>Mon Emploi du Temps</span>
                    </a>
                    <a href="{{ route('etudiant.presences') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-secondary transition-all {{ request()->routeIs('etudiant.presences') ? 'bg-secondary font-semibold' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 2 2m-2 4a4 4 0 118 0 4 4 0 01-8 0zM12 14a2 2 0 118 0 2 2 0 01-8 0zM5 21h14M12 17a5 5 0 00-5-5H7a5 5 0 00-5 5v2z"></path></svg>
                        <span>Mes Présences</span>
                    </a>
                @endif
            </nav>
            
            <!-- Footer with Logout -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-primary-dark">
                <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-vanilla hover:bg-red-600 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Navbar -->
        <nav class="bg-primary shadow-lg sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-4">
                        <!-- Hamburger Button -->
                        <button id="menuToggleBtn" class="p-2 text-vanilla hover:text-white hover:bg-secondary rounded-lg transition-all">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        
                        <!-- Logo -->
                        <a href="@auth
                            @if(auth()->user()->isAdmin())
                                {{ route('admin.dashboard') }}
                            @elseif(auth()->user()->isProfesseur())
                                {{ route('professeur.dashboard') }}
                            @else
                                {{ route('etudiant.dashboard') }}
                            @endif
                        @else
                            {{ route('login') }}
                        @endauth" class="flex items-center space-x-3">
                            <div class="h-12 w-12 bg-vanilla rounded-full flex items-center justify-center shadow-lg">
                                <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Study Space Logo" class="h-8 w-8 object-contain">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-lg font-bold text-vanilla">Study Space</span>
                                <span class="text-xs text-vanilla/80 hidden sm:block">Système Universitaire</span>
                            </div>
                        </a>
                        
                        @isset($currentSchoolYear)
                            <span class="bg-vanilla text-primary px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                                Année: {{ $currentSchoolYear->libelle }}
                            </span>
                        @endisset
                    </div>
                    
                    <!-- User Info -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 group">
                            <span class="text-vanilla text-sm sm:text-base">{{ auth()->user()->name }}</span>
                            @if(auth()->user()->profile_photo_url)
                                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover shadow-lg">
                            @else
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gradient-to-r from-secondary to-secondary-dark flex items-center justify-center text-vanilla font-bold text-xs sm:text-lg shadow-lg">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="py-4 sm:py-8">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-vanilla border border-secondary/30 text-primary px-4 py-3 rounded-xl shadow">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const menuToggleBtn = document.getElementById('menuToggleBtn');
            const logoutForm = document.getElementById('logoutForm');

            // Open/close sidebar when clicking toggle button
            function toggleSidebar() {
                if (sidebar.classList.contains('-translate-x-full')) {
                    // Open sidebar
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('opacity-0', 'pointer-events-none');
                    backdrop.classList.add('opacity-100');
                } else {
                    // Close sidebar
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('opacity-0', 'pointer-events-none');
                    backdrop.classList.remove('opacity-100');
                }
            }

            // Bind toggle button click
            if (menuToggleBtn) {
                menuToggleBtn.addEventListener('click', toggleSidebar);
            }

            // Bind backdrop click
            if (backdrop) {
                backdrop.addEventListener('click', toggleSidebar);
            }

            // Close when clicking any link in the sidebar
            if (sidebar) {
                const sidebarLinks = sidebar.querySelectorAll('a');
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        // If sidebar is open, close it
                        if (!sidebar.classList.contains('-translate-x-full')) {
                            toggleSidebar();
                        }
                        // Don't prevent default so navigation still happens
                    });
                });

                // Close when submitting logout form
                if (logoutForm) {
                    logoutForm.addEventListener('submit', function() {
                        if (!sidebar.classList.contains('-translate-x-full')) {
                            toggleSidebar();
                        }
                    });
                }
            }

            // Close sidebar when pressing ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar();
                }
            });
        });
    </script>
</body>
</html>