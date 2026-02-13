@extends('layouts.app')

@section('title', 'Détails Client')
@section('page-title', 'Détails Client')

@section('content')
<div class="space-y-6">
    <!-- Client Info -->
    <div class="rounded-lg bg-white p-6 shadow">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Informations du Client</h2>
            @if(auth()->user()->isAdmin() || auth()->user()->isCommercial())
            <a href="{{ route('clients.edit', $client) }}" class="text-blue-600 hover:text-blue-800">
                Modifier
            </a>
            @endif
        </div>

        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nom complet</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $client->nom_complet }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Entreprise</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $client->entreprise ?? '-' }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    <a href="mailto:{{ $client->email }}" class="text-blue-600 hover:text-blue-800">{{ $client->email }}</a>
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    <a href="tel:{{ $client->telephone }}" class="text-blue-600 hover:text-blue-800">{{ $client->telephone }}</a>
                </dd>
            </div>

            @if($client->adresse)
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $client->adresse }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <!-- Orders -->
    <div class="rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Commandes du Client</h3>
        </div>

        @if($client->orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">N° Commande</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Montant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($client->orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $order->numero_commande }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $order->date_commande->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</td>
                                <td class="px-6 py-4 text-sm">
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
                                    @endphp
                                    <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $badges[$order->statut] }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->statut)) }}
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
        @else
            <div class="px-6 py-12 text-center text-gray-500">
                <p>Aucune commande pour ce client</p>
            </div>
        @endif
    </div>

    <!-- Actions -->
        <div class="flex justify-between w-full">
            <a href="{{ route('clients.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Retour à la liste
            </a>
            @if(auth()->user()->isAdmin() || auth()->user()->isCommercial())
            <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                    Supprimer ce client
                </button>
            </form>
            @endif
        </div>
</div>
@endsection
