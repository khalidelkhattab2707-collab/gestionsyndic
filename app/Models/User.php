<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeSyndics($query)
    {
        return $query->where('role', 'syndic');
    }

    public function scopeCoproprietaires($query)
    {
        return $query->where('role', 'coproprietaire');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function isSyndic(): bool
    {
        return $this->role === 'syndic';
    }

    public function isCoproprietaire(): bool
    {
        return $this->role === 'coproprietaire';
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : asset('images/default-avatar.png');
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Résidences gérées par ce syndic */
    public function residences(): HasMany
    {
        return $this->hasMany(Residence::class, 'syndic_id');
    }

    /** Charges créées par ce syndic */
    public function charges(): HasMany
    {
        return $this->hasMany(Charge::class, 'syndic_id');
    }

    /** Annonces publiées par ce syndic */
    public function annonces(): HasMany
    {
        return $this->hasMany(Annonce::class, 'syndic_id');
    }

    /** Profil copropriétaire lié à ce compte */
    public function coproprietaire(): HasOne
    {
        return $this->hasOne(Coproprietaire::class);
    }

    /** Copropriétaires gérés par ce syndic */
    public function coproprietairesGeres(): HasMany
    {
        return $this->hasMany(Coproprietaire::class, 'syndic_id');
    }
}