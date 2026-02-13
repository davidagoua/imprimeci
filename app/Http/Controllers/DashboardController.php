<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        $stats = [];
        $recent_orders = [];

        // Statistiques de base pour tout le monde (opérationnelles)
        if ($user->role === 'technicien' || $user->role === 'infografiste') {
             // Tech/Infografiste : Commandes visibles et actives
            $stats['commandes_en_cours'] = Order::visibleFor($user)
                ->whereIn('statut', [
                    Order::STATUT_EN_ATTENTE, 
                    Order::STATUT_VALIDEE, 
                    Order::STATUT_EN_COURS, 
                    Order::STATUT_EN_CONCEPTION,
                    Order::STATUT_BAT_VALIDE,
                    Order::STATUT_EN_PRODUCTION
                ])->count();
            
            $recent_orders = Order::visibleFor($user)->latest()->limit(5)->get();
        } else {
            // Admin, Commercial, Caissier : Stats globales de volume
            $stats['total_clients'] = Client::count();
            $stats['total_orders'] = Order::count();
            $stats['orders_today'] = Order::whereDate('date_commande', today())->count();
        }

        // Statistiques financières (Uniquement Caissier et Admin)
        if ($user->isAdmin() || $user->isCaissier()) {
            $stats['total_recettes'] = Payment::sum('montant');
            $stats['recettes_jour'] = Payment::whereDate('date_paiement', today())->sum('montant');
            $stats['total_impayes'] = Order::all()->sum(function ($order) {
                 return $order->resteAPayer();
            });
        }
        
        // Commandes récentes (adapté au rôle)
        if (!isset($recent_orders) || empty($recent_orders)) { // Si pas défini plus haut
             $recent_orders = Order::visibleFor($user)->with('client')->latest()->limit(5)->get();
        }

        return view('dashboard', compact('stats', 'recent_orders'));
    }
}
