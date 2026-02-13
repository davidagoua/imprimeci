@extends('layouts.app')

@section('title', 'Détails Commande')
@section('page-title', 'Détails Commande')

@section('content')
<div class="space-y-6">
    <!-- Order Header -->
    <div class="rounded-lg bg-white p-6 shadow">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $order->numero_commande }}</h2>
                <p class="text-sm text-gray-600">Créée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
                <div class="mt-2 text-sm text-gray-500">
                    Statut: <span class="font-medium text-gray-900">{{ $order->statut_label }}</span>
                </div>
            </div>
            <div class="text-right">
                @php
                    $badges = [
                        'en_attente' => 'bg-yellow-100 text-yellow-800',
                        'validee' => 'bg-green-100 text-green-800',
                        'en_cours' => 'bg-blue-100 text-blue-800',
                        'en_conception' => 'bg-cyan-100 text-cyan-800',
                        'bat_valide' => 'bg-purple-100 text-purple-800',
                        'en_production' => 'bg-orange-100 text-orange-800',
                        'production_terminee' => 'bg-teal-100 text-teal-800',
                        'terminee' => 'bg-gray-100 text-gray-800',
                        'annulee' => 'bg-red-100 text-red-800',
                    ];
                @endphp
                <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $badges[$order->statut] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ $order->statut_label }}
                </span>
            </div>
        </div>

        <!-- Workflow Actions -->
        @php
            $transitions = $order->getAvailableMakeTransitions(auth()->user());
        @endphp

        @if(!empty($transitions['next']) || !empty($transitions['prev']))
        <div class="mt-6 border-t border-gray-100 pt-6">
            <h3 class="text-sm font-medium text-gray-500 mb-4">Actions de Workflow</h3>
            <div class="flex items-center space-x-4">
                @if(isset($transitions['prev']))
                <form action="{{ route('orders.status.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="statut" value="{{ $transitions['prev']['status'] }}">
                    <button type="submit" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <svg class="mr-2 -ml-1 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        {{ $transitions['prev']['label'] }}
                    </button>
                </form>
                @endif

                @if(isset($transitions['next']))
                @php
                    $btnColors = [
                        'green' => 'bg-green-600 hover:bg-green-700',
                        'blue' => 'bg-blue-600 hover:bg-blue-700',
                        'cyan' => 'bg-cyan-600 hover:bg-cyan-700',
                        'orange' => 'bg-orange-600 hover:bg-orange-700',
                        'teal' => 'bg-teal-600 hover:bg-teal-700',
                        'purple' => 'bg-purple-600 hover:bg-purple-700',
                        'gray' => 'bg-gray-600 hover:bg-gray-700',
                    ];
                    $btnClass = $btnColors[$transitions['next']['color'] ?? 'blue'] ?? 'bg-blue-600 hover:bg-blue-700';
                @endphp
                <form action="{{ route('orders.status.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="statut" value="{{ $transitions['next']['status'] }}">
                    <button type="submit" class="inline-flex items-center rounded-lg {{ $btnClass }} px-4 py-2 text-sm font-medium text-white shadow-sm">
                        {{ $transitions['next']['label'] }}
                        <svg class="ml-2 -mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif

        <dl class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Client</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    <a href="{{ route('clients.show', $order->client) }}" class="text-blue-600 hover:text-blue-800">
                        {{ $order->client->nom_complet }}
                    </a>
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Date de commande</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $order->date_commande->format('d/m/Y') }}</dd>
            </div>

            @if($order->notes)
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Notes</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->notes }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <!-- Order Items -->
    <div class="rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Articles commandés</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Quantité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isCaissier())
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Prix Unitaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Sous-total</th>
                        @endif
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $item->product->nom }}
                                <span class="text-gray-500">({{ $item->product->unite }})</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->quantite }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $badges[$item->statut] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $item->statut_label }}
                                </span>
                            </td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isCaissier())
                            <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($item->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ number_format($item->sous_total, 0, ',', ' ') }} FCFA</td>
                            @endif
                            <td class="px-6 py-4 text-right text-sm">
                                @php
                                    $itemTransitions = $item->getAvailableMakeTransitions(auth()->user());
                                @endphp
                                
                                <div class="flex justify-end space-x-2">
                                    @if(isset($itemTransitions['prev']))
                                    <form action="{{ route('order-items.status.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="{{ $itemTransitions['prev']['status'] }}">
                                        <button type="submit" class="text-gray-500 hover:text-gray-700 p-1" title="{{ $itemTransitions['prev']['label'] }}">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </button>
                                    </form>
                                    @endif

                                    @if(isset($itemTransitions['next']))
                                    @php
                                        $itemBtnClass = $btnColors[$itemTransitions['next']['color'] ?? 'blue'] ?? 'bg-blue-600 hover:bg-blue-700';
                                    @endphp
                                    <form action="{{ route('order-items.status.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="{{ $itemTransitions['next']['status'] }}">
                                        <button type="submit" class="inline-flex items-center rounded {{ $itemBtnClass }} px-2 py-1 text-xs font-medium text-white shadow-sm">
                                            {{ $itemTransitions['next']['label'] }}
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                @if(auth()->user()->isAdmin() || auth()->user()->isCaissier())
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right text-base font-semibold text-gray-900">Total:</td>
                        <td class="px-6 py-4 text-base font-bold text-blue-600">{{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    @if(auth()->user()->isAdmin() || auth()->user()->isCaissier())
    <!-- Financial Summary & Payments -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Payments List -->
        <div class="rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Paiements Reçus</h3>
                @if($order->estPayee())
                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                        Payée intégralement
                    </span>
                @else
                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                        Reste à payer
                    </span>
                @endif
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Mode</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Montant</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($order->payments as $payment)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $payment->date_paiement->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $payment->moyen_paiement_label }}
                                    @if($payment->reference)
                                        <br><span class="text-xs text-gray-500">{{ $payment->reference }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                    {{ number_format($payment->montant, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="text-blue-600 hover:text-blue-900 flex justify-end items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Reçu
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Aucun paiement enregistré</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="2" class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Total Payé:</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-green-600">{{ number_format($order->montantPaye(), 0, ',', ' ') }} FCFA</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Reste à Payer:</td>
                            <td class="px-6 py-3 text-right text-sm font-bold {{ $order->resteAPayer() > 0 ? 'text-red-600' : 'text-gray-600' }}">
                                {{ number_format($order->resteAPayer(), 0, ',', ' ') }} FCFA
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
    @endif

    <!-- Payment Modal -->
    @if(!$order->estPayee() && (auth()->user()->isAdmin() || auth()->user()->isCaissier()))
        <div x-data="{ open: false }">
            <!-- Trigger Button (Floating or Integrated) -->
            <div class="mt-4 flex justify-end">
                <button @click="open = true" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 shadow-md">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Ajouter un Paiement
                </button>
            </div>

            <!-- Modal Backdrop -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 backdrop-blur-sm p-4"
                 style="display: none;">
                
                <!-- Modal Panel -->
                <div x-show="open" 
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="w-full max-w-md overflow-hidden rounded-lg bg-white shadow-xl">
                    
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Enregistrer un Paiement</h3>
                        <button @click="open = false" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('orders.payments.store', $order) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        
                        <div>
                            <label for="montant" class="block text-sm font-medium text-gray-700">Montant (FCFA)</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" name="montant" id="montant" max="{{ $order->resteAPayer() }}" required autofocus
                                       class="block w-full rounded-md border-gray-300 pl-3 pr-12 focus:border-blue-500 focus:ring-blue-500 sm:text-sm" 
                                       placeholder="0" value="{{ old('montant', $order->resteAPayer()) }}">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">FCFA</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="moyen_paiement" class="block text-sm font-medium text-gray-700">Moyen de Paiement</label>
                            <select name="moyen_paiement" id="moyen_paiement" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="especes">Espèces</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="carte">Carte Bancaire</option>
                                <option value="cheque">Chèque</option>
                                <option value="virement">Virement</option>
                            </select>
                        </div>

                        <div>
                            <label for="reference" class="block text-sm font-medium text-gray-700">Référence (Optionnel)</label>
                            <input type="text" name="reference" id="reference" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                   placeholder="Numéro de chèque, Transaction ID...">
                        </div>

                        <div>
                            <label for="date_paiement" class="block text-sm font-medium text-gray-700">Date du Paiement</label>
                            <input type="datetime-local" name="date_paiement" id="date_paiement" required
                                   value="{{ now()->format('Y-m-d\TH:i') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" @click="open = false" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Annuler
                            </button>
                            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                Valider l'encaissement
                            </button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
@endif

    <!-- Actions -->
    <div class="flex justify-between">
        <a href="{{ route('orders.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Retour à la liste
        </a>
        <div class="flex space-x-3">
            @if($order->statut !== 'annulee' && (auth()->user()->isAdmin() || auth()->user()->isCommercial()))
                <a href="{{ route('orders.edit', $order) }}" class="rounded-lg bg-yellow-600 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-700">
                    Modifier
                </a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Annuler la commande
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
