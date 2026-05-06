<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'residence_id',
        'number',
        'floor',
        'surface_area',
        'quota_share',
        'type',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'floor'        => 'integer',
            'surface_area' => 'float',
            'quota_share'  => 'float',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeForResidence($query, int $residenceId)
    {
        return $query->where('residence_id', $residenceId);
    }

    public function scopeWithActiveCopro($query)
    {
        return $query->whereHas('coproprietaires', fn($q) => $q->wherePivot('is_active', true));
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    /** Ex: "A101 (Étage 1 - F3)" */
    public function getLabelAttribute(): string
    {
        $parts = [$this->number];
        if ($this->floor !== null) {
            $parts[] = 'Étage ' . $this->floor;
        }
        if ($this->type) {
            $parts[] = $this->type;
        }
        return implode(' — ', $parts);
    }

    public function getQuotaShareFormattedAttribute(): string
    {
        return $this->quota_share ? number_format($this->quota_share, 2) . ' %' : 'Non défini';
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Résidence parent */
    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    /**
     * Copropriétaires liés à cet appartement
     * Pivot: ownership_type, start_date, end_date, is_active
     */
    public function coproprietaires(): BelongsToMany
    {
        return $this->belongsToMany(
            Coproprietaire::class,
            'apartment_coproprietaire'
        )
        ->withPivot(['ownership_type', 'start_date', 'end_date', 'is_active'])
        ->withTimestamps();
    }

    /** Copropriétaires actuellement actifs */
    public function activeCoproprietaires(): BelongsToMany
    {
        return $this->coproprietaires()->wherePivot('is_active', true);
    }

    /** Répartitions de charges liées à cet appartement */
    public function chargeRepartitions(): HasMany
    {
        return $this->hasMany(ChargeCoproprietaire::class);
    }
}