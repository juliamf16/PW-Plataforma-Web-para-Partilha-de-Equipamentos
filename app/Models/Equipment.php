<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'description',
        'type',
        'reservation_price',
    ];

    public function reservations(): BelongsToMany
    {
        return $this->belongsToMany(Reservation::class, 'equipments_reservations', 'equipment_id', 'reservation_id');
    }

    // Classe CSS do fundo do card, conforme a categoria
    public function getVisualClassAttribute(): string
    {
        return match ($this->type) {
            'Sound System' => 'bg-som',
            'Video System' => 'bg-video',
            'Light System' => 'bg-luzes',
            default => 'bg-outro',
        };
    }
}
