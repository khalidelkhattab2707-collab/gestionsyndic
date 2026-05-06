<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Annonce extends Model
{
    use HasFactory;

    protected $fillable = [
        'syndic_id',
        'residence_id',
        'title',
        'content',
        'type',
        'meeting_date',
        'meeting_location',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'datetime',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeDraft($query)
    {
        return $query->where('is_published', false);
    }

    public function scopeReunions($query)
    {
        return $query->where('type', 'reunion');
    }

    public function scopeUrgent($query)
    {
        return $query->where('type', 'urgent');
    }

    /** Annonces visibles par une résidence donnée (globales + spécifiques) */
    public function scopeVisibleForResidence($query, int $residenceId)
    {
        return $query->where(function ($q) use ($residenceId) {
            $q->whereNull('residence_id')
              ->orWhere('residence_id', $residenceId);
        })->published();
    }

    public function scopeUpcomingMeetings($query)
    {
        return $query->where('type', 'reunion')
                     ->where('meeting_date', '>', now())
                     ->orderBy('meeting_date');
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'annonce'     => 'Annonce',
            'reunion'     => 'Réunion',
            'urgent'      => 'Urgent',
            'information' => 'Information',
            default       => ucfirst($this->type),
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'annonce'     => 'blue',
            'reunion'     => 'purple',
            'urgent'      => 'red',
            'information' => 'green',
            default       => 'gray',
        };
    }

    public function getIsGlobalAttribute(): bool
    {
        return is_null($this->residence_id);
    }

    public function getIsReunionAttribute(): bool
    {
        return $this->type === 'reunion';
    }

    // ─── Méthodes métier ─────────────────────────────────────────────────────

    public function publish(): void
    {
        $this->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    public function unpublish(): void
    {
        $this->update([
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Syndic auteur */
    public function syndic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'syndic_id');
    }

    /** Résidence ciblée (null = toutes) */
    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }
}