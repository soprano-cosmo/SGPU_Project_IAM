<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Système Universitaire</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @auth
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-6">
                        <span class="text-xl font-bold text-gray-800">Système Universitaire</span>
                        @if($currentSchoolYear)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                                Année scolaire : {{ $currentSchoolYear->libelle }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-4">
                        @php
                            $isDashboard = request()->routeIs(['admin.dashboard', 'professeur.dashboard', 'etudiant.dashboard']);
                            $isLoginPage = request()->routeIs('login');
                            
                            // Determine dashboard route based on role
                            if (auth()->user()->isAdmin()) {
                                $dashboardRoute = route('admin.dashboard');
                            } elseif (auth()->user()->isProfesseur()) {
                                $dashboardRoute = route('professeur.dashboard');
                            } else {
                                $dashboardRoute = route('etudiant.dashboard');
                            }
                        @endphp
                        
                        @if(!$isDashboard && !$isLoginPage)
                            <a href="{{ $dashboardRoute }}" class="flex items-center space-x-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                <span>Tableau de bord</span>
                            </a>
                        @endif
                        
                        <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 group">
                            <span class="text-gray-700">{{ auth()->user()->name }}</span>
                            @if(auth()->user()->profile_photo_url)
                                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover shadow-lg group-hover:shadow-xl group-hover:scale-105 transition-all">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:shadow-xl group-hover:scale-105 transition-all">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                            @endif
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Déconnexion</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="py-8">
        @auth
            @php
                // Exclure les tableaux de bord et la page de connexion
                $isDashboard = request()->routeIs(['admin.dashboard', 'professeur.dashboard', 'etudiant.dashboard']);
                $isLoginPage = request()->routeIs('login');
            @endphp
            @if(!$isDashboard && !$isLoginPage)
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
                    <x-back-button />
                </div>
            @endif
        @endauth

        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
