<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Study Space - Système de Gestion Universitaire</title>

        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-50">
        <div class="min-h-screen flex flex-col items-center justify-center relative overflow-hidden">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img 
                    src="{{ asset('images/graduation-bg.jpeg') }}" 
                    alt="Background" 
                    class="w-full h-full object-cover"
                />
                <!-- Overlay to improve readability -->
                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 via-indigo-900/50 to-purple-900/40"></div>
            </div>

            <!-- Welcome Card -->
            <div class="relative z-10 max-w-2xl w-full mx-4 text-center">
                <div class="mx-auto h-40 w-40 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-full flex items-center justify-center shadow-2xl mb-8">
                    <img src="{{ asset('images/study-space-logo.jpeg') }}" alt="Study Space Logo" class="h-32 w-32 object-contain" />
                </div>
                
                <h1 class="text-5xl font-extrabold text-white mb-4 drop-shadow-lg">Study Space</h1>
                <p class="text-xl text-blue-100 mb-12 drop-shadow-md">Système de Gestion Universitaire complet et moderne</p>

                <div class="space-y-4">
                    @if (Route::has('login'))
                        @auth
                            <a
                                href="{{ url('/dashboard') }}"
                                class="inline-flex items-center justify-center px-10 py-4 border border-transparent text-xl font-bold rounded-2xl shadow-xl text-white bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl"
                            >
                                Aller au Tableau de Bord
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center justify-center px-10 py-4 border border-transparent text-xl font-bold rounded-2xl shadow-xl text-white bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl"
                            >
                                Se Connecter à l'Application
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </body>
</html>
