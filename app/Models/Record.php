<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Record extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'type'
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    // Texto do estado em português (para as views)
    public function getStateLabelAttribute(): string
    {
        return match ($this->type) {
            'Reserved' => 'Reservada',
            'In use' => 'Em uso',
            'Returned' => 'Devolvida',
            default => (string) $this->type,
        };
    }

    // Classe CSS do badge do estado
    public function getStateClassAttribute(): string
    {
        return match ($this->type) {
            'Reserved' => 'badge-reserved',
            'In use' => 'badge-inuse',
            'Returned' => 'badge-returned',
            default => 'badge-tipo',
        };
    }
}
