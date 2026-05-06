<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChargeCoproprietaire extends Model
{
    use HasFactory;

    protected $table = 'charge_coproprietaire';

    protected $fillable = [
        'charge_id',
        'coproprietaire_id',
        'apartment_id',
        'amount_due',
        'amount_paid',
        'balance',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount_due'  => 'float',
            'amount_paid' => 'float',
            'balance'     => 'float',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeUnpaid($query)
    {
        return $query->whereIn('status', ['pending', 'partial', 'overdue']);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'partial' => 'Partiel',
            'paid'    => 'Payé',
            'overdue' => 'En retard',
            default   => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'partial' => 'orange',
            'paid'    => 'green',
            'overdue' => 'red',
            default   => 'gray',
        };
    }

    public function getPaymentProgressAttribute(): float
    {
        if (!$this->amount_due) return 0;
        return round(($this->amount_paid / $this->amount_due) * 100, 2);
    }

    public function getAmountDueFormattedAttribute(): string
    {
        return number_format($this->amount_due, 2, ',', ' ') . ' MAD';
    }

    public function getAmountPaidFormattedAttribute(): string
    {
        return number_format($this->amount_paid, 2, ',', ' ') . ' MAD';
    }

    public function getBalanceFormattedAttribute(): string
    {
        return number_format($this->balance, 2, ',', ' ') . ' MAD';
    }

    // ─── Méthodes métier ─────────────────────────────────────────────────────

    /**
     * Recalcule amount_paid, balance et status à partir des paiements réels.
     * À appeler après chaque nouveau paiement.
     */
    public function recalculate(): void
    {
        $totalPaid = $this->paiements()->sum('amount_paid');
        $balance   = $this->amount_due - $totalPaid;

        $status = match(true) {
            $balance <= 0   => 'paid',
            $totalPaid > 0  => 'partial',
            $this->charge->due_date && $this->charge->due_date->isPast() => 'overdue',
            default         => 'pending',
        };

        $this->update([
            'amount_paid' => max(0, $totalPaid),
            'balance'     => max(0, $balance),
            'status'      => $status,
        ]);
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Charge concernée */
    public function charge(): BelongsTo
    {
        return $this->belongsTo(Charge::class);
    }

    /** Copropriétaire concerné */
    public function coproprietaire(): BelongsTo
    {
        return $this->belongsTo(Coproprietaire::class);
    }

    /** Appartement concerné */
    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    /** Paiements effectués pour cette répartition */
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }
}