<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charge extends Model
{
    use HasFactory;

    protected $fillable = [
        'residence_id',
        'syndic_id',
        'title',
        'description',
        'total_amount',
        'distribution_type',
        'period_start',
        'period_end',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'float',
            'period_start' => 'date',
            'period_end'   => 'date',
            'due_date'     => 'date',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())->where('status', 'active');
    }

    public function scopeForResidence($query, int $residenceId)
    {
        return $query->where('residence_id', $residenceId);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status === 'active';
    }

    public function getTotalAmountFormattedAttribute(): string
    {
        return number_format($this->total_amount, 2, ',', ' ') . ' MAD';
    }

    /** Montant total effectivement encaissé */
    public function getTotalCollectedAttribute(): float
    {
        return (float) $this->repartitions()->sum('amount_paid');
    }

    /** Montant total encore dû */
    public function getTotalRemainingAttribute(): float
    {
        return (float) $this->repartitions()->sum('balance');
    }

    /** Taux de recouvrement en % */
    public function getRecoveryRateAttribute(): float
    {
        if (!$this->total_amount) return 0;
        return round(($this->total_collected / $this->total_amount) * 100, 2);
    }

    public function getDistributionTypeLabelAttribute(): string
    {
        return match($this->distribution_type) {
            'quota'  => 'Par quote-part',
            'equal'  => 'Parts égales',
            'manual' => 'Répartition manuelle',
            default  => $this->distribution_type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'  => 'Brouillon',
            'active' => 'Active',
            'closed' => 'Clôturée',
            default  => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft'  => 'gray',
            'active' => 'green',
            'closed' => 'blue',
            default  => 'gray',
        };
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Résidence concernée */
    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    /** Syndic créateur */
    public function syndic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'syndic_id');
    }

    /** Sous-charges (décomposition) */
    public function sousCharges(): HasMany
    {
        return $this->hasMany(SousCharge::class);
    }

    /** Répartitions par copropriétaire */
    public function repartitions(): HasMany
    {
        return $this->hasMany(ChargeCoproprietaire::class);
    }

    /** Répartitions non soldées */
    public function repartitionsEnCours(): HasMany
    {
        return $this->hasMany(ChargeCoproprietaire::class)
                    ->whereIn('status', ['pending', 'partial', 'overdue']);
    }
}