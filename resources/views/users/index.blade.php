@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('page-title', 'Liste des Utilisateurs')

@section('content')
<div class="space-y-6" x-data="{ roleFilter: '{{ request('role', 'all') }}', statusFilter: '{{ request('actif', 'all') }}' }">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Utilisateurs</h1>
        <a href="{{ route('users.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouvel Utilisateur
        </a>
    </div>

    <!-- Filters -->
    <div class="flex space-x-2">
        <select x-model="roleFilter" @change="window.location.href = '{{ route('users.index') }}?role=' + roleFilter + '&actif=' + statusFilter"
                class="rounded-md border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <option value="all">Tous les rôles</option>
            <option value="admin">Administrateur</option>
            <option value="commercial">Commercial</option>
            <option value="caissier">Caissier</option>
            <option value="infografiste">Infografiste</option>
            <option value="technicien">Technicien</option>
        </select>

        <select x-model="statusFilter" @change="window.location.href = '{{ route('users.index') }}?role=' + roleFilter + '&actif=' + statusFilter"
                class="rounded-md border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <option value="all">Tous les statuts</option>
            <option value="1">Actifs uniquement</option>
            <option value="0">Inactifs uniquement</option>
        </select>
    </div>

    <!-- Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Rôle</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date création</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $roleBadges = [
                                        'admin' => 'bg-purple-100 text-purple-800',
                                        'commercial' => 'bg-blue-100 text-blue-800',
                                        'caissier' => 'bg-green-100 text-green-800',
                                        'infografiste' => 'bg-yellow-100 text-yellow-800',
                                        'technicien' => 'bg-orange-100 text-orange-800',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $roleBadges[$user->role] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $user->role_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $user->actif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $user->actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('users.show', $user) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                    <a href="{{ route('users.edit', $user) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                                    @if($user->actif)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir désactiver cet utilisateur ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Désactiver</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <p>Aucun utilisateur trouvé</p>
                                <a href="{{ route('users.create') }}" class="mt-2 inline-block text-blue-600 hover:text-blue-800">Ajouter le premier utilisateur</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
