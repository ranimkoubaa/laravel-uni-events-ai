<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'draft' => 'Brouillon',
        'published' => 'Publié',
        'cancelled' => 'Annulé',
        'completed' => 'Terminé',
    ];

    protected $fillable = [
        'category_id',
        'created_by',
        'salle_id',
        'organisateur_id',
        'superviseur_id',
        'title',
        'slug',
        'excerpt',
        'description',
        'image',
        'start_date',
        'end_date',
        'location',
        'address',
        'city',
        'capacity',
        'price',
        'is_free',
        'status',
        'is_featured',
        'registration_open',
        'organizer',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'capacity' => 'integer',
            'price' => 'decimal:2',
            'is_free' => 'boolean',
            'is_featured' => 'boolean',
            'registration_open' => 'boolean',
        ];
    }

    /**
     * Cache mémoire du nombre de participants inscrits pour cette instance.
     * Évite de relancer la même requête plusieurs fois par page.
     */
    protected ?int $registeredPeopleCountCache = null;

    protected static function booted(): void
    {
        static::saving(function (Event $event) {
            if (blank($event->slug)) {
                $event->slug = Str::slug($event->title).'-'.Str::lower(Str::random(4));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Salle associée.
     */
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    /**
     * Organisateur.
     */
    public function organisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organisateur_id');
    }

    /**
     * Superviseur.
     */
    public function superviseur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'superviseur_id');
    }

    public function speakers(): BelongsToMany
    {
        return $this->belongsToMany(Speaker::class)->withPivot('role')->withTimestamps();
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(EventSession::class)->orderBy('starts_at');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Événements visibles sur le site.
     */
    public function scopeVisibleOnFront(Builder $query): Builder
    {
        return $query->whereIn('status', ['published', 'completed']);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>=', now())->orderBy('start_date');
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('start_date', '<', now())->orderByDesc('start_date');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Événements gérés par l'utilisateur.
     */
    public function scopeManagedBy(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($user) {
            $query->where('organisateur_id', $user->id)
                ->orWhere('created_by', $user->id);
        });
    }

    public function isManagedBy(?User $user): bool
    {
        return $user !== null && $user->canManageEvent($this);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset($this->image)
            : asset('assets/img/blog/latest-b/latest-1.jpg'));
    }

    public function isUpcoming(): bool
    {
        return $this->start_date !== null && $this->start_date->isFuture();
    }

    public function isPast(): bool
    {
        return $this->end_date
            ? $this->end_date->isPast()
            : $this->start_date->isPast();
    }

    /**
     * Précharge le nombre de participants inscrits en une seule requête
     * pour éviter le N+1 sur les listes d'événements.
     */
    public function scopeWithRegistrationStats(Builder $query): Builder
    {
        return $query->withSum(
            ['registrations as registered_people_count' => fn (Builder $query) => $query->where('status', '!=', 'cancelled')],
            'participants_count',
        );
    }

    public function registeredPeopleCount(): int
    {
        // Valeur issue de withRegistrationStats() (select subquery).
        if (array_key_exists('registered_people_count', $this->attributes)) {
            return (int) $this->attributes['registered_people_count'];
        }

        // Relation déjà chargée : calcul en mémoire, sans nouvelle requête.
        if ($this->relationLoaded('registrations')) {
            return (int) $this->registrations
                ->where('status', '!=', 'cancelled')
                ->sum('participants_count');
        }

        return $this->registeredPeopleCountCache ??= (int) $this->registrations()
            ->where('status', '!=', 'cancelled')
            ->sum('participants_count');
    }

    /**
     * Réinitialise le cache si les inscriptions de cet événement changent.
     */
    public function forgetRegistrationStats(): void
    {
        $this->registeredPeopleCountCache = null;
        unset($this->attributes['registered_people_count']);
    }

    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->registeredPeopleCount());
    }

    public function isFull(): bool
    {
        return $this->remainingSeats() <= 0;
    }

    public function canRegister(): bool
    {
        return $this->status === 'published'
            && $this->registration_open
            && ! $this->isPast()
            && ! $this->isFull();
    }

    public function getDateLabelAttribute(): string
    {
        $start = $this->start_date->locale('fr');

        if (! $this->end_date || $this->start_date->isSameDay($this->end_date)) {
            return $start->translatedFormat('d F Y');
        }

        return $start->translatedFormat('d').' - '.$this->end_date->locale('fr')->translatedFormat('d F Y');
    }

    public function getTimeLabelAttribute(): string
    {
        $start = $this->start_date->format('H:i');

        if (! $this->end_date) {
            return $start;
        }

        return $start.' - '.$this->end_date->format('H:i');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'published' => '#1b7f72',
            'cancelled' => '#b3261e',
            'completed' => '#1e4b9a',
            default => '#868e96',
        };
    }
}
