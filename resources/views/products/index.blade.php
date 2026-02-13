@extends('layouts.app')

@section('title', 'Produits')
@section('page-title', 'Liste des Produits')

@section('content')
<div class="space-y-6" x-data="{ filter: '{{ request('actif', 'all') }}' }">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Produits</h1>
        @if(auth()->user()->isAdmin() || auth()->user()->isCommercial())
        <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouveau Produit
        </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="flex space-x-2">
        <select x-model="filter" @change="window.location.href = filter === 'all' ? '{{ route('products.index') }}' : '{{ route('products.index') }}?actif=' + filter"
                class="rounded-md border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <option value="all">Tous les produits</option>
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
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Prix Unitaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Unité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $product->nom }}</div>
                                @if($product->description)
                                    <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($product->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $product->unite }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $product->actif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex justify-end space-x-3">
                                    @if(auth()->user()->isAdmin() || auth()->user()->isCommercial())
                                    <a href="{{ route('products.edit', $product) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir désactiver ce produit ?')">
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
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <p>Aucun produit trouvé</p>
                                <a href="{{ route('products.create') }}" class="mt-2 inline-block text-blue-600 hover:text-blue-800">Ajouter le premier produit</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
