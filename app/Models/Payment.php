<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'montant',
        'moyen_paiement',
        'reference',
        'date_paiement',
    ];

    protected $casts = [
        'date_paiement' => 'datetime',
        'montant' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMoyenPaiementLabelAttribute(): string
    {
        return match($this->moyen_paiement) {
            'especes' => 'Espèces',
            'mobile_money' => 'Mobile Money',
            'cheque' => 'Chèque',
            'virement' => 'Virement',
            'carte' => 'Carte Bancaire',
            default => $this->moyen_paiement,
        };
    }
}
