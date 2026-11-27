<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Badge extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'nom',
        'description',
        'qr_code',
        'image',
        'date_generation',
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

    /**
     * Crée ou recrée le badge.
     */
    public static function genererPour(Registration $registration): self
    {
        $badge = static::firstOrNew(['registration_id' => $registration->id]);

        $badge->nom = $registration->full_name;
        $badge->description = $registration->event?->title;
        $badge->qr_code = $badge->qr_code ?: static::nouveauCode();
        $badge->date_generation = now();
        $badge->save();

        return $badge;
    }

    public static function nouveauCode(): string
    {
        do {
            $code = 'BADGE-'.Str::upper(Str::random(12));
        } while (static::where('qr_code', $code)->exists());

        return $code;
    }

    /**
     * Cherche un badge par code.
     */
    public static function trouverParCode(string $code): ?self
    {
        return static::with('registration.event')
            ->where('qr_code', $code)
            ->first();
    }
}
