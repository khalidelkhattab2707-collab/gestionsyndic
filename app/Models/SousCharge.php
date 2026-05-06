<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SousCharge extends Model
{
    use HasFactory;

    protected $fillable = [
        'charge_id',
        'label',
        'amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
        ];
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getAmountFormattedAttribute(): string
    {
        return number_format($this->amount, 2, ',', ' ') . ' MAD';
    }

    /** Pourcentage que cette sous-charge représente dans la charge parente */
    public function getPercentageAttribute(): float
    {
        $total = $this->charge->total_amount;
        if (!$total) return 0;
        return round(($this->amount / $total) * 100, 2);
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Charge principale parente */
    public function charge(): BelongsTo
    {
        return $this->belongsTo(Charge::class);
    }
}