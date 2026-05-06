<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reclamation extends Model
{
    use HasFactory;

    protected $fillable = [
        'coproprietaire_id',
        'residence_id',
        'apartment_id',
        'title',
        'description',
        'category',
        'priority',
        'status',
        'attachment',
        'syndic_response',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['submitted', 'in_progress']);
    }

    public function scopeUrgent($query)
    {
        return $query->where('priority', 'urgent');
    }

    public function scopeForResidence($query, int $residenceId)
    {
        return $query->where('residence_id', $residenceId);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'submitted'   => 'Soumise',
            'in_progress' => 'En traitement',
            'resolved'    => 'Résolue',
            'closed'      => 'Fermée',
            default       => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'submitted'   => 'blue',
            'in_progress' => 'yellow',
            'resolved'    => 'green',
            'closed'      => 'gray',
            default       => 'gray',
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match($this->priority) {
            'low'    => 'Faible',
            'normal' => 'Normal',
            'high'   => 'Élevé',
            'urgent' => 'Urgent',
            default  => $this->priority,
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'low'    => 'gray',
            'normal' => 'blue',
            'high'   => 'orange',
            'urgent' => 'red',
            default  => 'gray',
        };
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment ? asset('storage/' . $this->attachment) : null;
    }

    public function getIsOpenAttribute(): bool
    {
        return in_array($this->status, ['submitted', 'in_progress']);
    }

    // ─── Méthodes métier ─────────────────────────────────────────────────────

    public function markAsInProgress(): void
    {
        $this->update(['status' => 'in_progress']);
    }

    public function markAsResolved(string $response): void
    {
        $this->update([
            'status'          => 'resolved',
            'syndic_response' => $response,
            'resolved_at'     => now(),
        ]);
    }

    public function close(): void
    {
        $this->update(['status' => 'closed']);
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    /** Copropriétaire demandeur */
    public function coproprietaire(): BelongsTo
    {
        return $this->belongsTo(Coproprietaire::class);
    }

    /** Résidence concernée */
    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    /** Appartement concerné (optionnel) */
    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}