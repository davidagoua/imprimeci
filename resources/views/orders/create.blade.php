@extends('layouts.app')

@section('title', 'Nouvelle Commande')
@section('page-title', 'Nouvelle Commande')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="rounded-lg bg-white p-6 shadow" 
         x-data="{
             items: [{ product_id: '', quantite: 1, prix_unitaire: 0, sous_total: 0 }],
             products: {{ $products->toJson() }},
             addItem() {
                 this.items.push({ product_id: '', quantite: 1, prix_unitaire: 0, sous_total: 0 });
             },
             removeItem(index) {
                 if (this.items.length > 1) {
                     this.items.splice(index, 1);
                 }
             },
             updatePrice(index) {
                 const productId = this.items[index].product_id;
                 const product = this.products.find(p => p.id == productId);
                 if (product) {
                     this.items[index].prix_unitaire = product.prix_unitaire;
                     this.updateSubtotal(index);
                 }
             },
             updateSubtotal(index) {
                 this.items[index].sous_total = this.items[index].quantite * this.items[index].prix_unitaire;
             },
             get total() {
                 return this.items.reduce((sum, item) => sum + parseFloat(item.sous_total || 0), 0);
             }
         }">
        
        <h2 class="mb-6 text-lg font-semibold text-gray-900">Informations de la Commande</h2>

        <form action="{{ route('orders.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">Client <span class="text-red-500">*</span></label>
                    <select name="client_id" id="client_id" required
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('client_id') border-red-500 @enderror">
                        <option value="">Sélectionner un client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->nom_complet }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date_commande" class="block text-sm font-medium text-gray-700">Date de commande <span class="text-red-500">*</span></label>
                    <input type="date" name="date_commande" id="date_commande" value="{{ old('date_commande', date('Y-m-d')) }}" required
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('date_commande') border-red-500 @enderror">
                    @error('date_commande')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="statut" class="block text-sm font-medium text-gray-700">Statut <span class="text-red-500">*</span></label>
                <select name="statut" id="statut" required
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('statut') border-red-500 @enderror">
                    <option value="en_attente" {{ old('statut', 'en_attente') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="terminee" {{ old('statut') == 'terminee' ? 'selected' : '' }}>Terminée</option>
                </select>
                @error('statut')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Order Items -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900">Articles de la commande</h3>
                    <button type="button" @click="addItem()" 
                            class="inline-flex items-center rounded-lg bg-green-600 px-3 py-2 text-sm font-semibold text-white hover:bg-green-700">
                        <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Ajouter un article
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-12 md:col-span-4">
                                    <label class="block text-sm font-medium text-gray-700">Produit</label>
                                    <select x-model="item.product_id" @change="updatePrice(index)"
                                            :name="`items[${index}][product_id]`" required
                                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        <option value="">Sélectionner</option>
                                        <template x-for="product in products" :key="product.id">
                                            <option :value="product.id" x-text="`${product.nom} (${product.unite})`"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="col-span-6 md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Quantité</label>
                                    <input type="number" x-model.number="item.quantite" @input="updateSubtotal(index)"
                                           :name="`items[${index}][quantite]`" min="1" required
                                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                </div>

                                <div class="col-span-6 md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Prix unit.</label>
                                    <input type="number" x-model.number="item.prix_unitaire" readonly
                                           :name="`items[${index}][prix_unitaire]`"
                                           class="mt-1 block w-full rounded-md border border-gray-300 bg-gray-100 px-3 py-2 text-sm shadow-sm">
                                </div>

                                <div class="col-span-10 md:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Sous-total</label>
                                    <div class="mt-1 rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900" 
                                         x-text="item.sous_total.toLocaleString('fr-FR') + ' FCFA'">
                                    </div>
                                </div>

                                <div class="col-span-2 md:col-span-1 flex items-end">
                                    <button type="button" @click="removeItem(index)" :disabled="items.length === 1"
                                            class="w-full rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg class="h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Total -->
                <div class="rounded-lg border-2 border-blue-200 bg-blue-50 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-gray-900">Total de la commande:</span>
                        <span class="text-2xl font-bold text-blue-600" x-text="total.toLocaleString('fr-FR') + ' FCFA'"></span>
                    </div>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" id="notes" rows="3"
                          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('orders.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Créer la commande
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
