<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Http\Requests\PaymentRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request, Order $order)
    {
        $data = $request->validated();
        
        $payment = $order->payments()->create([
            'user_id' => auth()->id(),
            'montant' => $data['montant'],
            'moyen_paiement' => $data['moyen_paiement'],
            'reference' => $data['reference'] ?? null,
            'date_paiement' => $data['date_paiement'],
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Generate and download the receipt PDF.
     */
    public function downloadReceipt(Payment $payment)
    {
        $order = $payment->order;
        $order->load(['client', 'items.product']);
        
        $pdf = Pdf::loadView('payments.receipt', compact('payment', 'order'));
        
        return $pdf->download('recu-paiement-' . $payment->id . '.pdf');
    }
}
