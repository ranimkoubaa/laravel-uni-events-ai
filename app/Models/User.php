<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'prenom', 'email', 'password', 'is_admin', 'telephone', 'photo',
    'adresse', 'date_naissance', 'role', 'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Rôles.
     */
    public const ROLES = [
        'administrateur' => 'Administrateur',
        'organisateur' => 'Organisateur',
        'participant' => 'Participant',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'date_naissance' => 'date',
        ];
    }

    /**
     * Compte associé.
     */
    public function compte(): HasOne
    {
        return $this->hasOne(Compte::class);
    }

    /**
     * Demande de compte Organisateur.
     */
    public function organizerRequest(): HasOne
    {
        return $this->hasOne(OrganizerRequest::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Événements créés.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    /**
     * Événements organisés.
     */
    public function evenementsOrganises(): HasMany
    {
        return $this->hasMany(Event::class, 'organisateur_id');
    }

    /**
     * Événements supervisés.
     */
    public function evenementsSupervises(): HasMany
    {
        return $this->hasMany(Event::class, 'superviseur_id');
    }

    /**
     * Inscriptions.
     */
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin || $this->role === 'administrateur';
    }

    /**
     * L'organisateur gère ses événements.
     */
    public function isOrganizer(): bool
    {
        return $this->role === 'organisateur';
    }

    public function isParticipant(): bool
    {
        return ! $this->isAdmin() && ! $this->isOrganizer();
    }

    /**
     * Peut gérer un événement.
     */
    public function canManageEvent(Event $event): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isOrganizer()
            && ($event->organisateur_id === $this->id || $event->created_by === $this->id);
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    public function getNomCompletAttribute(): string
    {
        return trim(($this->prenom ? $this->prenom.' ' : '').$this->name);
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->photo
            ? asset($this->photo)
            : asset('assets/img/team-member/team-1.jpg'));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
