@extends('layouts.app')

@section('title', 'Modifier Utilisateur')
@section('page-title', 'Modifier Utilisateur')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-6 text-lg font-semibold text-gray-900">Modifier l'Utilisateur</h2>

        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nom complet <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="mb-2 text-sm font-medium text-gray-700">Changer le mot de passe (optionnel)</p>
                <p class="mb-4 text-xs text-gray-500">Laissez vide si vous ne souhaitez pas modifier le mot de passe</p>
                
                <div class="space-y-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                        <input type="password" name="password" id="password" minlength="8"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700">Rôle <span class="text-red-500">*</span></label>
                <select name="role" id="role" required
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('role') border-red-500 @enderror">
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>👑 Administrateur - Accès complet</option>
                    <option value="commercial" {{ old('role', $user->role) == 'commercial' ? 'selected' : '' }}>💼 Commercial - Gestion clients et commandes</option>
                    <option value="caissier" {{ old('role', $user->role) == 'caissier' ? 'selected' : '' }}>💰 Caissier - Gestion des paiements</option>
                    <option value="infografiste" {{ old('role', $user->role) == 'infografiste' ? 'selected' : '' }}>🎨 Infografiste - Préparation des fichiers</option>
                    <option value="technicien" {{ old('role', $user->role) == 'technicien' ? 'selected' : '' }}>🖨️ Technicien - Production et impression</option>
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div x-data="{ actif: {{ old('actif', $user->actif) ? 'true' : 'false' }} }">
                <label class="flex items-center">
                    <input type="checkbox" name="actif" value="1" x-model="actif"
                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Compte actif</span>
                </label>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('users.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
