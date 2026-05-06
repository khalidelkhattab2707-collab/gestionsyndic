<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coproprietaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'syndic_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'national_id',
        'address',
        'notes',
    ];

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeForSyndic($query, int $syndicId)
    {
        return $query->where('syndic_id', $syndicId);
    }

    public function scopeWithDebt($query)
    {
        return $query->whereHas('repartitions', fn($q) => $q->where('balance', '>', 0));
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /** Solde total restant dû (toutes charges confondues) */
    public function getTotalBalanceAttribute(): float
    {
        return (float) $this->repartitions()->sum('balance');
    }

    /** Montant total payé (toutes charges confondues) */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->paiements()->sum('amount_paid');
    }

    public function getHasDebtAttribute(): bool
    {
        return $this->repartitions()->where('balance', '>', 0)->exists();
    }

    public function getHasOverdueAttribute(): bool
    {
        return $this->repartitions()->where('status', 'overdue')->exists();
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Compte utilisateur (connexion) — optionnel */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Syndic gestionnaire */
    public function syndic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'syndic_id');
    }

    /**
     * Appartements possédés / occupés
     * Pivot: ownership_type, start_date, end_date, is_active
     */
    public function apartments(): BelongsToMany
    {
        return $this->belongsToMany(
            Apartment::class,
            'apartment_coproprietaire'
        )
        ->withPivot(['ownership_type', 'start_date', 'end_date', 'is_active'])
        ->withTimestamps();
    }

    /** Appartements actifs uniquement */
    public function activeApartments(): BelongsToMany
    {
        return $this->apartments()->wherePivot('is_active', true);
    }

    /** Lignes de répartition des charges */
    public function repartitions(): HasMany
    {
        return $this->hasMany(ChargeCoproprietaire::class);
    }

    /** Répartitions impayées ou partielles */
    public function repartitionsEnCours(): HasMany
    {
        return $this->hasMany(ChargeCoproprietaire::class)
                    ->whereIn('status', ['pending', 'partial', 'overdue']);
    }

    /** Historique des paiements */
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    /** Réclamations soumises */
    public function reclamations(): HasMany
    {
        return $this->hasMany(Reclamation::class);
    }
}