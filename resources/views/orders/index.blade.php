@extends('layouts.app')

@section('title', 'Commandes')
@section('page-title', 'Liste des Commandes')

@section('content')
<div class="space-y-6" x-data="{ statusFilter: '{{ request('statut', 'all') }}' }">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Commandes</h1>
        @if(auth()->user()->isAdmin() || auth()->user()->isCommercial())
        <a href="{{ route('orders.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouvelle Commande
        </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="flex space-x-2">
        <select x-model="statusFilter" @change="window.location.href = statusFilter === 'all' ? '{{ route('orders.index') }}' : '{{ route('orders.index') }}?statut=' + statusFilter"
                class="rounded-md border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <option value="all">Tous les statuts</option>
            <option value="en_attente">En attente</option>
            <option value="en_cours">En cours</option>
            <option value="terminee">Terminée</option>
            <option value="annulee">Annulée</option>
        </select>
    </div>

    <!-- Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">N° Commande</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $order->numero_commande }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->client->nom_complet }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->date_commande->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4">
                                @php
                                    $badges = [
                                        'en_attente' => 'bg-yellow-100 text-yellow-800',
                                        'validee' => 'bg-green-100 text-green-800',
                                        'en_cours' => 'bg-blue-100 text-blue-800',
                                        'en_conception' => 'bg-indigo-100 text-indigo-800',
                                        'bat_valide' => 'bg-purple-100 text-purple-800',
                                        'en_production' => 'bg-orange-100 text-orange-800',
                                        'production_terminee' => 'bg-teal-100 text-teal-800',
                                        'terminee' => 'bg-gray-100 text-gray-800',
                                        'annulee' => 'bg-red-100 text-red-800',
                                    ];
                                    $labels = [
                                        'en_attente' => 'En attente',
                                        'validee' => 'Validée',
                                        'en_cours' => 'En cours',
                                        'en_conception' => 'En conception',
                                        'bat_valide' => 'BAT Validé',
                                        'en_production' => 'En production',
                                        'production_terminee' => 'Production terminée',
                                        'terminee' => 'Terminée',
                                        'annulee' => 'Annulée',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $badges[$order->statut] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $labels[$order->statut] ?? $order->statut }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                    @if($order->statut !== 'annulee' && (auth()->user()->isAdmin() || auth()->user()->isCommercial()))
                                        <a href="{{ route('orders.edit', $order) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <p>Aucune commande trouvée</p>
                                <a href="{{ route('orders.create') }}" class="mt-2 inline-block text-blue-600 hover:text-blue-800">Créer la première commande</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
