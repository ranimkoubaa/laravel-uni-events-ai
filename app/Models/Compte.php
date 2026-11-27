<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Compte extends Model
{
    use HasFactory;

    public const ETATS = [
        'actif' => 'Actif',
        'desactive' => 'Désactivé',
    ];

    protected $fillable = [
        'user_id',
        'profil',
        'date_creation',
        'etat',
    ];

    protected function casts(): array
    {
        return [
            'date_creation' => 'date',
        ];
    }

    /**
     * Utilisateur associé.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getEtatLabelAttribute(): string
    {
        return self::ETATS[$this->etat] ?? ucfirst($this->etat);
    }

    public function estActif(): bool
    {
        return $this->etat === 'actif';
    }
}
