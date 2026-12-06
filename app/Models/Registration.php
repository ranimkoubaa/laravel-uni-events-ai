<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Registration extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'cancelled' => 'Annulée',
    ];

    public const PAYMENT_STATUSES = [
        'pending' => 'Non payé',
        'paid' => 'Payé',
        'refunded' => 'Remboursé',
    ];

    protected $fillable = [
        'event_id',
        'ticket_type_id',
        'user_id',
        'reference',
        'first_name',
        'last_name',
        'email',
        'phone',
        'institution',
        'study_level',
        'participants_count',
        'amount',
        'status',
        'payment_status',
        'checked_in_at',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'participants_count' => 'integer',
            'amount' => 'decimal:2',
            'checked_in_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Registration $registration) {
            if (blank($registration->reference)) {
                $registration->reference = static::generateReference();
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    /**
     * Participant.
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Badge associé.
     */
    public function badge(): HasOne
    {
        return $this->hasOne(Badge::class);
    }

    /**
     * Certificat associé.
     */
    public function certificat(): HasOne
    {
        return $this->hasOne(Certificat::class);
    }

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }

    /**
     * Une inscription sans montant dû ne nécessite pas de paiement.
     * Le montant enregistré reste la source de vérité pour le participant.
     */
    public function isFree(): bool
    {
        return (float) $this->amount <= 0;
    }

    /**
     * Le certificat n'est accessible qu'après validation de la présence.
     */
    public function canGetCertificate(): bool
    {
        return $this->status === 'confirmed' && $this->isCheckedIn();
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'IIT-'.date('Y').'-'.Str::upper(Str::random(6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim($this->first_name.' '.$this->last_name));
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => '#1b7f72',
            'cancelled' => '#b3261e',
            default => '#b7791f',
        };
    }

    public function getPaymentLabelAttribute(): string
    {
        if ($this->isFree()) {
            return 'Paiement non requis';
        }

        return self::PAYMENT_STATUSES[$this->payment_status] ?? ucfirst($this->payment_status);
    }

    public function getAmountLabelAttribute(): string
    {
        return $this->isFree()
            ? 'Gratuit'
            : number_format((float) $this->amount, 2, ',', ' ').' DT';
    }

    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    /**
     * Inscriptions visibles par l'équipe.
     */
    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->whereHas('event', fn ($query) => $query->managedBy($user));
    }

    /**
     * Inscriptions du participant.
     */
    public function scopeForParticipant($query, User $user)
    {
        return $query->where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('email', $user->email);
        });
    }

    /**
     * Vérifie le propriétaire.
     */
    public function isOwnedBy(User $user): bool
    {
        return (int) $this->user_id === $user->id
            || strtolower((string) $this->email) === strtolower((string) $user->email);
    }

    public function isManagedBy(?User $user): bool
    {
        return $user !== null && $this->event !== null && $user->canManageEvent($this->event);
    }
}
