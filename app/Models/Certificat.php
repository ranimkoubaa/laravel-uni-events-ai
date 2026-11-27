<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificat extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'titre',
        'date_generation',
        'fichier',
    ];

    protected function casts(): array
    {
        return [
            'date_generation' => 'datetime',
        ];
    }

    /**
     * Inscription associée.
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public static function genererPour(Registration $registration): self
    {
        $certificat = static::firstOrNew(['registration_id' => $registration->id]);

        $certificat->titre = 'Certificat — '.$registration->event?->title;
        $certificat->date_generation = now();
        $certificat->save();

        return $certificat;
    }

    public function getNumeroAttribute(): string
    {
        return 'CERT-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}
