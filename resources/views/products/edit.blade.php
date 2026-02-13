@extends('layouts.app')

@section('title', 'Modifier Produit')
@section('page-title', 'Modifier Produit')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-6 text-lg font-semibold text-gray-900">Informations du Produit</h2>

        <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700">Nom du produit <span class="text-red-500">*</span></label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $product->nom) }}" required
                       class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('nom') border-red-500 @enderror">
                @error('nom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="prix_unitaire" class="block text-sm font-medium text-gray-700">Prix unitaire (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" name="prix_unitaire" id="prix_unitaire" value="{{ old('prix_unitaire', $product->prix_unitaire) }}" step="0.01" min="0" required
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('prix_unitaire') border-red-500 @enderror">
                    @error('prix_unitaire')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unite" class="block text-sm font-medium text-gray-700">Unité <span class="text-red-500">*</span></label>
                    <input type="text" name="unite" id="unite" value="{{ old('unite', $product->unite) }}" required
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('unite') border-red-500 @enderror">
                    @error('unite')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div x-data="{ actif: {{ old('actif', $product->actif) ? 'true' : 'false' }} }">
                <label class="flex items-center">
                    <input type="checkbox" name="actif" value="1" x-model="actif" 
                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Produit actif</span>
                </label>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('products.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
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
