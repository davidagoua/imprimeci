@extends('layouts.app')

@section('title', 'Détails Utilisateur')
@section('page-title', 'Détails Utilisateur')

@section('content')
<div class="space-y-6">
    <!-- User Information -->
    <div class="rounded-lg bg-white p-6 shadow">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-600">{{ $user->email }}</p>
            </div>
            <div class="text-right">
                @php
                    $roleBadges = [
                        'admin' => 'bg-purple-100 text-purple-800',
                        'commercial' => 'bg-blue-100 text-blue-800',
                        'caissier' => 'bg-green-100 text-green-800',
                        'infografiste' => 'bg-yellow-100 text-yellow-800',
                        'technicien' => 'bg-orange-100 text-orange-800',
                    ];
                @endphp
                <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $roleBadges[$user->role] }}">
                    {{ $user->role_label }}
                </span>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Statut du compte</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $user->actif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $user->actif ? 'Actif' : 'Inactif' }}
                    </span>
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Membre depuis</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</dd>
            </div>

            @if($user->isCommercial() && $user->orders->count() > 0)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nombre de commandes créées</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->orders->count() }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Montant total des commandes</dt>
                    <dd class="mt-1 text-sm font-semibold text-gray-900">
                        {{ number_format($user->orders->sum('montant_total'), 0, ',', ' ') }} FCFA
                    </dd>
                </div>
            @endif
        </dl>
    </div>

    <!-- Recent Orders (for commercials) -->
    @if($user->isCommercial() && $user->orders->count() > 0)
        <div class="rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Dernières Commandes</h3>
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
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($user->orders->take(10) as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $order->numero_commande }}
                                    </a>
                                </td>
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
                                    @endphp
                                    <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $badges[$order->statut] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->statut)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Actions -->
    <div class="flex justify-between">
        <a href="{{ route('users.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Retour à la liste
        </a>
        <div class="flex space-x-3">
            <a href="{{ route('users.edit', $user) }}" class="rounded-lg bg-yellow-600 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-700">
                Modifier
            </a>
            @if($user->actif)
                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir désactiver cet utilisateur ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Désactiver
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
