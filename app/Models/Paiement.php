<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'charge_coproprietaire_id',
        'coproprietaire_id',
        'syndic_id',
        'amount_paid',
        'payment_date',
        'payment_method',
        'reference',
        'receipt_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid'  => 'float',
            'payment_date' => 'date',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeForCoproprietaire($query, int $coproId)
    {
        return $query->where('coproprietaire_id', $coproId);
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('payment_date', now()->year);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereYear('payment_date', now()->year)
                     ->whereMonth('payment_date', now()->month);
    }

    public function scopeByMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getAmountPaidFormattedAttribute(): string
    {
        return number_format($this->amount_paid, 2, ',', ' ') . ' MAD';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash'     => 'Espèces',
            'virement' => 'Virement bancaire',
            'cheque'   => 'Chèque',
            'en_ligne' => 'Paiement en ligne',
            default    => ucfirst($this->payment_method),
        };
    }

    public function getPaymentMethodIconAttribute(): string
    {
        return match($this->payment_method) {
            'cash'     => '💵',
            'virement' => '🏦',
            'cheque'   => '📄',
            'en_ligne' => '💳',
            default    => '💰',
        };
    }

    // ─── Méthodes statiques ───────────────────────────────────────────────────

    /**
     * Générer un numéro de reçu unique au format REC-YYYY-NNNNN
     */
    public static function generateReceiptNumber(): string
    {
        $year = now()->year;
        $lastCount = static::whereYear('created_at', $year)->count();
        return 'REC-' . $year . '-' . str_pad($lastCount + 1, 5, '0', STR_PAD_LEFT);
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Ligne de répartition concernée */
    public function chargeCoproprietaire(): BelongsTo
    {
        return $this->belongsTo(ChargeCoproprietaire::class);
    }

    /** Copropriétaire payeur */
    public function coproprietaire(): BelongsTo
    {
        return $this->belongsTo(Coproprietaire::class);
    }

    /** Syndic qui a enregistré le paiement */
    public function syndic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'syndic_id');
    }

    /** Accès direct à la charge via la répartition */
    public function getChargeAttribute(): ?Charge
    {
        return $this->chargeCoproprietaire?->charge;
    }
}