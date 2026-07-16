@extends('layouts.app')

@section('title', 'Recuva Password')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary">Recuva Password</h1>
        <p class="mt-2 text-primary/70">
            Forcez la réinitialisation du mot de passe d'un utilisateur. À sa prochaine connexion,
            il devra obligatoirement en définir un nouveau.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif

    @if(session('temp_password') && session('temp_user'))
        <div class="mb-6 bg-accent border-2 border-secondary rounded-xl p-5">
            <h2 class="font-bold text-primary text-lg mb-2">Mot de passe temporaire à transmettre</h2>
            <p class="text-sm text-primary/80 mb-3">
                Communiquez ces identifiants à
                <strong>{{ session('temp_user')['name'] }}</strong>
                ({{ session('temp_user')['email'] }}) de manière sécurisée.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                <code class="bg-primary text-accent px-4 py-2 rounded-lg text-lg font-mono tracking-wider">
                    {{ session('temp_password') }}
                </code>
                <p class="text-xs text-primary/60">
                    L'utilisateur devra se connecter avec ce mot de passe, puis en créer un nouveau immédiatement.
                </p>
            </div>
        </div>
    @endif

    {{-- Filtres rôles --}}
    <div class="mb-4 flex flex-wrap gap-2">
        @php
            $tabs = [
                'tous' => 'Tous',
                'admin' => 'Administrateurs',
                'professeur' => 'Professeurs',
                'etudiant' => 'Étudiants',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.recuva-password.index', array_filter(['role' => $key, 'search' => $search ?: null])) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ $roleFilter === $key
                          ? 'bg-secondary text-white'
                          : 'bg-accent text-primary hover:bg-accent-dark' }}">
                {{ $label }}
                <span class="opacity-70">({{ $counts[$key] ?? 0 }})</span>
            </a>
        @endforeach
    </div>

    {{-- Recherche --}}
    <form method="GET" action="{{ route('admin.recuva-password.index') }}" class="mb-6 bg-white border border-primary/10 rounded-xl p-4 flex flex-col sm:flex-row gap-3">
        @if($roleFilter !== 'tous')
            <input type="hidden" name="role" value="{{ $roleFilter }}">
        @endif
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Rechercher par nom ou email…"
               class="flex-1 border-2 border-secondary/30 rounded-lg px-3 py-2.5 text-primary focus:border-secondary focus:outline-none">
        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-accent font-semibold rounded-lg transition">
            Rechercher
        </button>
        @if($search !== '')
            <a href="{{ route('admin.recuva-password.index', ['role' => $roleFilter]) }}"
               class="px-5 py-2.5 bg-accent hover:bg-accent-dark text-primary font-semibold rounded-lg transition text-center">
                Effacer
            </a>
        @endif
    </form>

    <div class="bg-white border border-primary/10 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-primary text-accent">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold">Nom</th>
                        <th class="text-left px-4 py-3 font-semibold">Prénom</th>
                        <th class="text-left px-4 py-3 font-semibold">Email</th>
                        <th class="text-center px-4 py-3 font-semibold">Rôle</th>
                        <th class="text-center px-4 py-3 font-semibold">Statut mot de passe</th>
                        <th class="text-center px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/10">
                    @forelse($users as $user)
                        @php($identite = $user->parseNomPrenom())
                        <tr class="hover:bg-accent/30 {{ $user->needs_password_customization ? 'bg-amber-50/50' : '' }}">
                            <td class="px-4 py-3 font-semibold text-primary">{{ $identite['nom'] }}</td>
                            <td class="px-4 py-3 text-primary">{{ $identite['prenom'] }}</td>
                            <td class="px-4 py-3 text-primary/80">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block text-xs font-semibold uppercase px-2 py-1 rounded bg-accent text-primary">
                                    {{ $user->role?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($user->needs_password_customization || $user->first_login)
                                    <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-amber-100 text-amber-900">
                                        En attente de réinitialisation
                                    </span>
                                @else
                                    <span class="inline-block text-xs font-semibold px-2 py-1 rounded bg-green-100 text-green-800">
                                        Actif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($user->id === auth()->id())
                                    <span class="text-primary/40 text-xs">Votre compte</span>
                                @elseif(!$user->is_active)
                                    <span class="text-red-600 text-xs font-semibold">Compte désactivé</span>
                                @else
                                    <form method="POST"
                                          action="{{ route('admin.recuva-password.force', $user) }}"
                                          onsubmit="return confirm('Forcer la réinitialisation du mot de passe de {{ addslashes($user->name) }} ?\n\nUn mot de passe temporaire lui sera attribué.');">
                                        @csrf
                                        @if($roleFilter !== 'tous')
                                            <input type="hidden" name="role" value="{{ $roleFilter }}">
                                        @endif
                                        @if($search !== '')
                                            <input type="hidden" name="search" value="{{ $search }}">
                                        @endif
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-secondary hover:bg-secondary-dark text-white text-xs font-semibold rounded-lg transition">
                                            Forcer la réinitialisation
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-primary/50">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-4 py-3 border-t border-primary/10">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
