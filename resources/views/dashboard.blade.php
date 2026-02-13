@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        
        {{-- Stats Opérationnelles (Admin, Commercial, Tech, Infografiste) --}}
        @if(isset($stats['total_clients']))
        <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Clients</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['total_clients'] }}</p>
                </div>
                <div class="rounded-full bg-blue-100 p-3">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        @endif

        @if(isset($stats['total_products']))
        <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Produits Actifs</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['total_products'] }}</p>
                </div>
                <div class="rounded-full bg-green-100 p-3">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>
        @endif

        @if(isset($stats['total_orders']))
        <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Commandes</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="rounded-full bg-purple-100 p-3">
                    <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
        @endif

        @if(isset($stats['commandes_en_cours']))
        <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Commandes En Cours</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['commandes_en_cours'] }}</p>
                </div>
                <div class="rounded-full bg-yellow-100 p-3">
                     <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        @endif

        {{-- Stats Financières (Caissier / Admin uniquement) --}}
        @if(isset($stats['total_recettes']))
        <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Recettes Totales</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['total_recettes'], 0, ',', ' ') }} F</p>
                </div>
                <div class="rounded-full bg-green-100 p-3">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Recettes du Jour</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['recettes_jour'], 0, ',', ' ') }} F</p>
                </div>
                <div class="rounded-full bg-blue-100 p-3">
                   <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

         <div class="rounded-lg bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Impayés (Dettes)</p>
                    <p class="mt-2 text-3xl font-semibold text-red-600">{{ number_format($stats['total_impayes'], 0, ',', ' ') }} F</p>
                </div>
                <div class="rounded-full bg-red-100 p-3">
                    <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>
        @endif

    </div>

    <!-- Recent Orders -->
    @if(count($recent_orders) > 0)
    <div class="rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Commandes Récentes</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">N° Commande</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($recent_orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $order->numero_commande }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->client->nom_complet }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->date_commande->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4">
                                @php
                                    $badges = [
                                        'en_attente' => 'bg-yellow-100 text-yellow-800',
                                        'en_cours' => 'bg-blue-100 text-blue-800',
                                        'terminee' => 'bg-green-100 text-green-800',
                                        'annulee' => 'bg-red-100 text-red-800',
                                    ];
                                    $labels = [
                                        'en_attente' => 'En attente',
                                        'en_cours' => 'En cours',
                                        'terminee' => 'Terminée',
                                        'annulee' => 'Annulée',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $badges[$order->statut] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $labels[$order->statut] ?? $order->statut }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        {{-- Bouton Commande accessible aux commerciaux et admins --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isCommercial())
            <a href="{{ route('orders.create') }}" class="block rounded-lg border-2 border-dashed border-gray-300 p-6 text-center hover:border-blue-500 hover:bg-blue-50">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nouvelle Commande</h3>
                <p class="mt-1 text-sm text-gray-500">Créer une nouvelle commande</p>
            </a>

            <a href="{{ route('clients.create') }}" class="block rounded-lg border-2 border-dashed border-gray-300 p-6 text-center hover:border-blue-500 hover:bg-blue-50">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nouveau Client</h3>
                <p class="mt-1 text-sm text-gray-500">Ajouter un nouveau client</p>
            </a>

            <a href="{{ route('products.create') }}" class="block rounded-lg border-2 border-dashed border-gray-300 p-6 text-center hover:border-blue-500 hover:bg-blue-50">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nouveau Produit</h3>
                <p class="mt-1 text-sm text-gray-500">Ajouter un nouveau produit</p>
            </a>
        @endif
    </div>
</div>
@endsection
