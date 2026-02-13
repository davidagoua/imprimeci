<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    // Status Constants (Shared with Order)
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDEE = 'validee';
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_EN_CONCEPTION = 'en_conception';
    const STATUT_BAT_VALIDE = 'bat_valide';
    const STATUT_EN_PRODUCTION = 'en_production';
    const STATUT_PRODUCTION_TERMINEE = 'production_terminee';
    const STATUT_TERMINEE = 'terminee';
    const STATUT_ANNULEE = 'annulee';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantite',
        'prix_unitaire',
        'sous_total',
        'statut',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'sous_total' => 'decimal:2',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            $item->sous_total = $item->quantite * $item->prix_unitaire;
        });

        static::saved(function ($item) {
            $item->order->syncStatus();
        });
    }

    /**
     * Get the label for the current status.
     */
    public function getStatutLabelAttribute(): string
    {
        return Order::getStatusLabels()[$this->statut] ?? $this->statut;
    }

    /**
     * Get available transitions for this item.
     */
    public function getAvailableMakeTransitions(User $user): array
    {
        $transitions = [];

        switch ($this->statut) {
            case self::STATUT_VALIDEE:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_EN_COURS,
                        'label' => 'Accuser réception et Valider',
                        'color' => 'blue'
                    ];
                }
                break;

            case self::STATUT_EN_COURS:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_EN_CONCEPTION,
                        'label' => 'Commencer la conception',
                        'color' => 'cyan'
                    ];
                }
                break;

            case self::STATUT_EN_CONCEPTION:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_BAT_VALIDE,
                        'label' => 'Valider BAT (Fichiers prêts)',
                        'color' => 'purple'
                    ];
                }
                break;

            case self::STATUT_BAT_VALIDE:
                if ($user->role === 'technicien' || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_EN_PRODUCTION,
                        'label' => 'Lancer l\'impression',
                        'color' => 'blue'
                    ];
                }
                break;

            case self::STATUT_EN_PRODUCTION:
                if ($user->role === 'technicien' || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_PRODUCTION_TERMINEE,
                        'label' => 'Terminer la production',
                        'color' => 'green'
                    ];
                }
                break;
        }

        // Backward Transitions
        switch ($this->statut) {
            case self::STATUT_EN_COURS:
                 if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['prev'] = ['status' => self::STATUT_VALIDEE, 'label' => 'Retour à Validée'];
                 }
                 break;
            case self::STATUT_EN_CONCEPTION:
                 if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['prev'] = ['status' => self::STATUT_EN_COURS, 'label' => 'Retour à En cours'];
                 }
                 break;
             case self::STATUT_BAT_VALIDE:
                  if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['prev'] = ['status' => self::STATUT_EN_CONCEPTION, 'label' => 'Reprendre conception'];
                  }
                  break;
             case self::STATUT_EN_PRODUCTION:
                   if ($user->role === 'technicien' || $user->isAdmin()) {
                    $transitions['prev'] = ['status' => self::STATUT_BAT_VALIDE, 'label' => 'Arrêter production'];
                   }
                   break;
             case self::STATUT_PRODUCTION_TERMINEE:
                   if ($user->role === 'technicien' || $user->isAdmin()) {
                    $transitions['prev'] = ['status' => self::STATUT_EN_PRODUCTION, 'label' => 'Retour en production'];
                   }
                   break;
        }

        return $transitions;
    }

    /**
     * Get the order that owns the order item.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product for the order item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
