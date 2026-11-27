<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class EventSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'speaker_id',
        'title',
        'description',
        'starts_at',
        'ends_at',
        'room',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function speaker(): BelongsTo
    {
        return $this->belongsTo(Speaker::class);
    }

    public function getTimeLabelAttribute(): string
    {
        $start = $this->starts_at?->format('H:i');

        return $this->ends_at
            ? $start.' - '.$this->ends_at->format('H:i')
            : $start;
    }

    public function getDayLabelAttribute(): string
    {
        return $this->starts_at
            ? Carbon::parse($this->starts_at)->locale('fr')->translatedFormat('l d F Y')
            : '';
    }
}
