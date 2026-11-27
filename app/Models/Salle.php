<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salle extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'capacite',
        'batiment',
    ];

    protected function casts(): array
    {
        return [
            'capacite' => 'integer',
        ];
    }

    /**
     * Événements de la salle.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('nom');
    }

    public function getLibelleAttribute(): string
    {
        return $this->capacite > 0
            ? $this->nom.' ('.$this->capacite.' places)'
            : $this->nom;
    }
}
