<?php

namespace Database\Factories;

use App\Models\Record;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Record>
 */
class RecordFactory extends Factory
{
    /**
     * Estado por defeito: reserva feita, ainda por utilizar.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory(),
            'type' => 'Reserved',
        ];
    }

    public function reserved(): static
    {
        return $this->state(fn () => ['type' => 'Reserved']);
    }

    public function inUse(): static
    {
        return $this->state(fn () => ['type' => 'In use']);
    }

    public function returned(): static
    {
        return $this->state(fn () => ['type' => 'Returned']);
    }
}
