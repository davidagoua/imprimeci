<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    // Status Constants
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
        'numero_commande',
        'client_id',
        'commercial_id',
        'date_commande',
        'statut',
        'montant_total',
        'notes',
    ];

    protected $casts = [
        'date_commande' => 'date',
        'montant_total' => 'decimal:2',
    ];

    /**
     * Get all available statuses status labels.
     */
    public static function getStatusLabels(): array
    {
        return [
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_VALIDEE => 'Validée',
            self::STATUT_EN_COURS => 'En cours',
            self::STATUT_EN_CONCEPTION => 'En conception',
            self::STATUT_BAT_VALIDE => 'BAT Validé',
            self::STATUT_EN_PRODUCTION => 'En production',
            self::STATUT_PRODUCTION_TERMINEE => 'Production terminée',
            self::STATUT_TERMINEE => 'Livrée / Terminée',
            self::STATUT_ANNULEE => 'Annulée',
        ];
    }

    /**
     * Get the label for the current status.
     */
    public function getStatutLabelAttribute(): string
    {
        return self::getStatusLabels()[$this->statut] ?? $this->statut;
    }

    /**
     * Scope a query to only include orders visible to the user.
     */
    public function scopeVisibleFor($query, User $user)
    {
        if ($user->isAdmin() || $user->isCommercial() || $user->isCaissier() || $user->isInfografiste()) {
            return $query;
        }

        if ($user->isTechnicien()) {
            // Technicien sees only active orders starting from 'en_cours'
            return $query->whereIn('statut', [
                self::STATUT_EN_COURS,
                self::STATUT_EN_CONCEPTION,
                self::STATUT_BAT_VALIDE,
                self::STATUT_EN_PRODUCTION,
                self::STATUT_PRODUCTION_TERMINEE,
                self::STATUT_TERMINEE
            ]);
        }

        return $query;
    }

    /**
     * Check allowed transitions based on user role and current status.
     * Returns an array of available next/prev actions.
     */
    public function getAvailableMakeTransitions(User $user): array
    {
        $transitions = [];
        
        switch ($this->statut) {
            case self::STATUT_EN_ATTENTE:
                if ($user->isCaissier() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_VALIDEE,
                        'label' => 'Valider la commande',
                        'color' => 'green'
                    ];
                }
                break;

            case self::STATUT_VALIDEE:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_EN_COURS,
                        'label' => 'Prendre en charge',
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
                if ($user->isTechnicien() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_EN_PRODUCTION,
                        'label' => 'Lancer l\'impression',
                        'color' => 'orange'
                    ];
                }
                break;

            case self::STATUT_EN_PRODUCTION:
                if ($user->isTechnicien() || $user->isAdmin()) {
                    $transitions['next'] = [
                        'status' => self::STATUT_PRODUCTION_TERMINEE,
                        'label' => 'Terminer la production',
                        'color' => 'teal'
                    ];
                }
                break;

            case self::STATUT_PRODUCTION_TERMINEE:
                if ($user->isCommercial() || $user->isAdmin()) {
                     $transitions['next'] = [
                        'status' => self::STATUT_TERMINEE,
                        'label' => 'Livrer et Clore',
                        'color' => 'gray'
                    ];
                }
                break;
        }

        // Global backward transitions
        switch ($this->statut) {
            case self::STATUT_VALIDEE:
                if ($user->isCaissier() || $user->isAdmin()) {
                    $transitions['prev'] = [
                        'status' => self::STATUT_EN_ATTENTE,
                        'label' => 'Annuler validation',
                    ];
                }
                break;
            case self::STATUT_EN_COURS:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['prev'] = [
                        'status' => self::STATUT_VALIDEE,
                        'label' => 'Retour à Validée',
                    ];
                }
                break;
            case self::STATUT_EN_CONCEPTION:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['prev'] = [
                        'status' => self::STATUT_EN_COURS,
                        'label' => 'Retour en attente conception',
                    ];
                }
                break;
            case self::STATUT_BAT_VALIDE:
                if ($user->isInfografiste() || $user->isAdmin()) {
                    $transitions['prev'] = [
                        'status' => self::STATUT_EN_CONCEPTION,
                        'label' => 'Reprendre conception',
                    ];
                }
                break;
            case self::STATUT_EN_PRODUCTION:
                if ($user->isTechnicien() || $user->isAdmin()) {
                    $transitions['prev'] = [
                        'status' => self::STATUT_BAT_VALIDE,
                        'label' => 'Arrêter production',
                    ];
                }
                break;
            case self::STATUT_PRODUCTION_TERMINEE:
                if ($user->isTechnicien() || $user->isAdmin()) {
                    $transitions['prev'] = [
                        'status' => self::STATUT_EN_PRODUCTION,
                        'label' => 'Retour en production',
                    ];
                }
                break;
        }

        return $transitions;
    }

    /**
     * Synchronize order status based on its items.
     */
    public function syncStatus(): void
    {
        $items = $this->items()->get();
        
        if ($items->isEmpty()) return;

        $statuses = $items->pluck('statut')->unique()->toArray();

        // All terminee -> terminee
        if (count($statuses) === 1 && $statuses[0] === self::STATUT_TERMINEE) {
            $this->updateQuietly(['statut' => self::STATUT_TERMINEE]);
            return;
        }

        // All production_terminee or terminee -> production_terminee
        $finishedOrDelivered = true;
        foreach($items as $item) {
            if ($item->statut !== self::STATUT_PRODUCTION_TERMINEE && $item->statut !== self::STATUT_TERMINEE) {
                $finishedOrDelivered = false;
                break;
            }
        }
        if ($finishedOrDelivered) {
            $this->updateQuietly(['statut' => self::STATUT_PRODUCTION_TERMINEE]);
            return;
        }

        // Priority logic for active states (Max state reachable)
        $priority = [
            self::STATUT_EN_PRODUCTION => 5,
            self::STATUT_BAT_VALIDE => 4,
            self::STATUT_EN_CONCEPTION => 3,
            self::STATUT_EN_COURS => 2,
            self::STATUT_VALIDEE => 1,
            self::STATUT_EN_ATTENTE => 0,
        ];

        $maxPriority = -1;
        $bestStatus = $this->statut;

        foreach ($items as $item) {
            if (isset($priority[$item->statut])) {
                if ($priority[$item->statut] > $maxPriority) {
                    $maxPriority = $priority[$item->statut];
                    $bestStatus = $item->statut;
                }
            }
        }

        if ($this->statut !== $bestStatus) {
            $this->updateQuietly(['statut' => $bestStatus]);
        }
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->numero_commande)) {
                // Temporary unique placeholder
                $order->numero_commande = 'TEMP-' . uniqid();
            }
        });

        static::created(function ($order) {
            if (str_starts_with($order->numero_commande, 'TEMP-')) {
                $order->numero_commande = str_pad($order->id, 6, '0', STR_PAD_LEFT);
                $order->saveQuietly();
            }
        });

        static::saved(function ($order) {
            $order->calculateTotal();
        });
    }

    /**
     * Get the client that owns the order.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the commercial (user) that created the order.
     */
    public function commercial(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commercial_id');
    }

    /**
     * Get the order items for the order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payments for the order.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the total amount paid.
     */
    public function montantPaye(): float
    {
        return $this->payments()->sum('montant');
    }

    /**
     * Get the remaining amount to pay.
     */
    public function resteAPayer(): float
    {
        return $this->montant_total - $this->montantPaye();
    }

    /**
     * Check if the order is fully paid.
     */
    public function estPayee(): bool
    {
        return $this->resteAPayer() <= 0;
    }

    /**
     * Get the products in the order.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'order_items')
            ->withPivot('quantite', 'prix_unitaire', 'sous_total')
            ->withTimestamps();
    }

    /**
     * Calculate and update the order total.
     */
    public function calculateTotal(): void
    {
        $total = $this->items()->sum('sous_total');
        $this->updateQuietly(['montant_total' => $total]);
    }
}
