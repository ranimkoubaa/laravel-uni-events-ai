<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizerRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'En attente',
        self::STATUS_APPROVED => 'Acceptée',
        self::STATUS_REJECTED => 'Refusée',
    ];

    public const EVENT_TYPES = [
        'conference' => 'Conférences',
        'atelier' => 'Ateliers',
        'formation' => 'Formations',
        'journee_scientifique' => 'Journées scientifiques',
        'hackathon' => 'Hackathons',
        'autre' => 'Autres événements',
    ];

    protected $fillable = [
        'user_id',
        'department',
        'motivation',
        'event_types',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'event_types' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Utilisateur qui a envoyé la demande.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Administrateur qui a traité la demande.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => '#1b7f72',
            self::STATUS_REJECTED => '#b3261e',
            default => '#b7791f',
        };
    }

    /**
     * Libellés des types d'événements souhaités.
     */
    protected function eventTypesLabels(): Attribute
    {
        return Attribute::get(function (): array {
            return collect($this->event_types ?? [])
                ->map(fn (string $type) => self::EVENT_TYPES[$type] ?? ucfirst(str_replace('_', ' ', $type)))
                ->values()
                ->all();
        });
    }
}
