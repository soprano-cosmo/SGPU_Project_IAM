@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold" style="color: #003153;">Utilisateurs</h1>
            <a href="{{ route('admin.users.create') }}" class="px-4 py-2 rounded-lg text-white" style="background-color: #3B8AB1;">Ajouter un utilisateur</a>
        </div>

        <!-- Role Filter Tabs -->
        <div class="flex gap-2 mb-6">
            <button class="role-tab px-4 py-2 rounded-lg font-medium transition-colors" style="background-color: #3B8AB1; color: white;" data-role-id="">Tous</button>
            @foreach($roles as $role)
                <button class="role-tab px-4 py-2 rounded-lg font-medium transition-colors border" style="border-color: #BED6E0; color: #003153;" data-role-id="{{ $role->id }}">{{ ucfirst($role->name) }}</button>
            @endforeach
        </div>

        <!-- Search Bar -->
        <div class="relative mb-6 max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="text-xl">🔍</span>
            </div>
            <input id="search-input" type="text" class="w-full pl-10 pr-10 py-3 border rounded-lg focus:outline-none focus:ring-2" style="border-color: #BED6E0; --tw-ring-color: #3B8AB1;" placeholder="Rechercher un utilisateur par nom, email...">
            <button id="clear-search" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 hidden">
                <span class="text-xl font-bold">×</span>
            </button>
        </div>

        <div id="users-container" class="bg-white rounded-xl shadow overflow-x-auto" style="border: 1px solid #BED6E0;">
            <table class="min-w-full divide-y" style="border-color: #BED6E0;">
                <thead style="background-color: #003153;">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Rôle</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Classe</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Niveau Licence</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Actions</th>
                    </tr>
                </thead>
                <tbody id="users-tbody" class="bg-white divide-y" style="border-color: #BED6E0;">
                    @foreach($users as $user)
                        <tr class="{{ !$user->is_active ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap" style="color: #003153;">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ ucfirst($user->role->name) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $user->classe ? $user->classe->libelle : '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $user->niveau_licence }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Désactivé</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-900 mr-2">Modifier</a>
                                
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-active', $user) }}" method="POST" class="inline mr-2">
                                        @csrf
                                        <button type="submit" class="{{ $user->is_active ? 'text-yellow-600 hover:text-yellow-900' : 'text-green-600 hover:text-green-900' }}" onclick="return confirm('Êtes-vous sûr de vouloir ' + '{{ $user->is_active ? 'désactiver' : 'activer' }}' + ' ce compte?')">
                                            {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                @endif

                                @if(!$user->isSuperAdmin())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">Supprimer</button>
                                    </form>
                                @elseif($user->id === auth()->id())
                                    <span class="text-gray-400 text-sm italic ml-2">Compte actuel</span>
                                @else
                                    <span class="text-gray-400 text-sm italic">Compte protégé</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleTabs = document.querySelectorAll('.role-tab');
            const searchInput = document.getElementById('search-input');
            const clearSearchBtn = document.getElementById('clear-search');
            const usersTbody = document.getElementById('users-tbody');
            
            let selectedRoleId = '';
            let searchTimeout;

            // Function to fetch and render users
            async function fetchAndRenderUsers() {
                try {
                    const url = new URL('{{ route('admin.api.users') }}');
                    url.searchParams.set('role_id', selectedRoleId);
                    url.searchParams.set('search', searchInput.value.trim());
                    
                    const response = await fetch(url);
                    const users = await response.json();
                    
                    renderUsers(users);
                } catch (error) {
                    console.error('Error fetching users:', error);
                }
            }

            // Function to render users
            function renderUsers(users) {
                usersTbody.innerHTML = '';
                
                if (users.length === 0) {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">Aucun utilisateur trouvé.</td>
                    `;
                    usersTbody.appendChild(tr);
                    return;
                }

                users.forEach(user => {
                    const tr = document.createElement('tr');
                    if (!user.is_active) {
                        tr.classList.add('bg-red-50');
                    }
                    
                    let statusBadge = '';
                    if (user.is_active) {
                        statusBadge = '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Actif</span>';
                    } else {
                        statusBadge = '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Désactivé</span>';
                    }

                    let roleName = user.role ? user.role.name : '';
                    let roleNameUc = roleName.charAt(0).toUpperCase() + roleName.slice(1);

                    let editUrl = '{{ route('admin.users.edit', ':id') }}'.replace(':id', user.id);
                    let toggleUrl = '{{ route('admin.users.toggle-active', ':id') }}'.replace(':id', user.id);
                    let destroyUrl = '{{ route('admin.users.destroy', ':id') }}'.replace(':id', user.id);
                    let isCurrentUser = user.id === {{ auth()->id() }};
                    let isSuperAdmin = user.email === '{{ \Database\Seeders\SuperAdminSeeder::SUPER_ADMIN_EMAIL }}';

                    let toggleButton = '';
                    if (!isCurrentUser) {
                        toggleButton = `
                            <form action="${toggleUrl}" method="POST" class="inline mr-2">
                                @csrf
                                <button type="submit" class="${user.is_active ? 'text-yellow-600 hover:text-yellow-900' : 'text-green-600 hover:text-green-900'}" onclick="return confirm('Êtes-vous sûr de vouloir ${user.is_active ? 'désactiver' : 'activer'} ce compte?')">
                                    ${user.is_active ? 'Désactiver' : 'Activer'}
                                </button>
                            </form>
                        `;
                    }

                    let deleteButtonOrMessage = '';
                    if (!isSuperAdmin) {
                        deleteButtonOrMessage = `
                            <form action="${destroyUrl}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">Supprimer</button>
                            </form>
                        `;
                    } else if (isCurrentUser) {
                        deleteButtonOrMessage = '<span class="text-gray-400 text-sm italic ml-2">Compte actuel</span>';
                    } else {
                        deleteButtonOrMessage = '<span class="text-gray-400 text-sm italic">Compte protégé</span>';
                    }

                    tr.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap" style="color: #003153;">${user.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">${user.email}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">${roleNameUc}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">${user.classe ? user.classe.libelle : '-'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">${user.niveau_licence}</td>
                        <td class="px-6 py-4 whitespace-nowrap">${statusBadge}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="${editUrl}" class="text-blue-600 hover:text-blue-900 mr-2">Modifier</a>
                            ${toggleButton}
                            ${deleteButtonOrMessage}
                        </td>
                    `;

                    usersTbody.appendChild(tr);
                });
            }

            // Role tab click handler
            roleTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    selectedRoleId = this.getAttribute('data-role-id');
                    
                    // Update tab styles
                    roleTabs.forEach(t => {
                        t.style.backgroundColor = 'white';
                        t.style.color = '#003153';
                        t.style.borderColor = '#BED6E0';
                    });
                    this.style.backgroundColor = '#3B8AB1';
                    this.style.color = 'white';
                    this.style.borderColor = 'transparent';
                    
                    fetchAndRenderUsers();
                });
            });

            // Search input handler with debounce
            searchInput.addEventListener('input', function() {
                if (this.value) {
                    clearSearchBtn.classList.remove('hidden');
                } else {
                    clearSearchBtn.classList.add('hidden');
                }
                
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(fetchAndRenderUsers, 300);
            });

            // Clear search button handler
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                this.classList.add('hidden');
                fetchAndRenderUsers();
            });
        });
    </script>
@endsection
