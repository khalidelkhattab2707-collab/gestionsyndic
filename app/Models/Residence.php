<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Residence extends Model
{
    use HasFactory;

    protected $fillable = [
        'syndic_id',
        'name',
        'address',
        'city',
        'postal_code',
        'total_apartments',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active'         => 'boolean',
            'total_apartments'  => 'integer',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForSyndic($query, int $syndicId)
    {
        return $query->where('syndic_id', $syndicId);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getFullAddressAttribute(): string
    {
        return trim($this->address . ', ' . $this->city . ' ' . $this->postal_code);
    }

    public function getActiveApartmentsCountAttribute(): int
    {
        return $this->apartments()->count();
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Syndic qui gère cette résidence */
    public function syndic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'syndic_id');
    }

    /** Appartements de cette résidence */
    public function apartments(): HasMany
    {
        return $this->hasMany(Apartment::class);
    }

    /** Charges créées pour cette résidence */
    public function charges(): HasMany
    {
        return $this->hasMany(Charge::class);
    }

    /** Annonces publiées pour cette résidence */
    public function annonces(): HasMany
    {
        return $this->hasMany(Annonce::class);
    }

    /** Réclamations soumises pour cette résidence */
    public function reclamations(): HasMany
    {
        return $this->hasMany(Reclamation::class);
    }
}