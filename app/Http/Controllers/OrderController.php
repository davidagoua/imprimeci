<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\OrderItem;
use App\Http\Requests\OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\OrderStatusUpdated;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::visibleFor(auth()->user())->with('client');

        // Filter by status if requested
        if ($request->has('statut')) {
            $query->where('statut', $request->input('statut'));
        }

        $orders = $query->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::orderBy('nom')->get();
        $products = Product::actif()->orderBy('nom')->get();
        return view('orders.create', compact('clients', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        DB::beginTransaction();

        try {
            // Create the order
            $order = Order::create([
                'client_id' => $request->client_id,
                'commercial_id' => auth()->id(), // Use current user as commercial
                'date_commande' => $request->date_commande,
                'statut' => $request->statut ?? Order::STATUT_EN_ATTENTE,
                'notes' => $request->notes,
            ]);

            // Create order items
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'statut' => $order->statut, // Sync with initial order status
                ]);
            }

            // Calculate total
            $order->calculateTotal();

            DB::commit();

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Commande créée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['client', 'items.product', 'payments']);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $order->load('items.product');
        $clients = Client::orderBy('nom')->get();
        $products = Product::actif()->orderBy('nom')->get();
        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrderRequest $request, Order $order)
    {
        DB::beginTransaction();

        try {
            // Update the order
            $order->update([
                'client_id' => $request->client_id,
                'date_commande' => $request->date_commande,
                'notes' => $request->notes,
            ]);

            // Check if we need to update item statuses or if it's a structural update
            // For now, simple logic: if items are provided, replace them.
            // But keep their status if possible? Usually edit is for en_attente orders.
            
            // Delete existing items
            $order->items()->delete();

            // Create new order items
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'statut' => $order->statut, // Re-sync with order status
                ]);
            }

            // Recalculate total
            $order->calculateTotal();

            DB::commit();

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Commande mise à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour de la commande: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Mark everything as cancelled
        DB::transaction(function () use ($order) {
            $order->update(['statut' => Order::STATUT_ANNULEE]);
            $order->items()->update(['statut' => OrderItem::STATUT_ANNULEE]);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Commande annulée avec succès.');
    }

    /**
     * Update the global order status (Bulk update for items).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'statut' => 'required|string',
        ]);

        $newStatus = $request->statut;
        
        // Security check: is transition allowed?
        $allowedTransitions = $order->getAvailableMakeTransitions(auth()->user());
        $isAllowed = false;

        // Check forward transitions
        if (isset($allowedTransitions['next']) && $allowedTransitions['next']['status'] === $newStatus) {
            $isAllowed = true;
        }

        // Check backward transitions
        if (isset($allowedTransitions['prev']) && $allowedTransitions['prev']['status'] === $newStatus) {
            $isAllowed = true;
        }

        if (!$isAllowed && !auth()->user()->isAdmin()) {
            return back()->with('error', 'Vous n\'êtes pas autorisé à effectuer ce changement de statut.');
        }

        $order->update(['statut' => $newStatus]);
        
        // Dispatch real-time notification
        event(new OrderStatusUpdated($order));

        return redirect()->route('orders.show', $order)->with('success', 'Statut de la commande mis à jour.');
    }

    /**
     * Update status for a specific order item.
     */
    public function updateItemStatus(Request $request, OrderItem $item)
    {
        $request->validate(['statut' => 'required|string']);
        $newStatus = $request->statut;

        // Security check
        $allowedTransitions = $item->getAvailableMakeTransitions(auth()->user());
        $isAllowed = false;
        
        if (isset($allowedTransitions['next']) && $allowedTransitions['next']['status'] === $newStatus) $isAllowed = true;
        if (isset($allowedTransitions['prev']) && $allowedTransitions['prev']['status'] === $newStatus) $isAllowed = true;

        if (!$isAllowed && !auth()->user()->isAdmin()) {
            return back()->with('error', 'Action non autorisée pour cet article.');
        }

        $item->update(['statut' => $newStatus]);
        // Parent Order status is updated via OrderItem saved hook (Observer pattern in boot)

        return back()->with('success', 'Statut de l\'article mis à jour.');
    }
}
