<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use phpDocumentor\Reflection\Types\Nullable;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state (reserva futura, ainda por utilizar).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addDays(fake()->numberBetween(1, 30));

        return [
            'user_id' => User::factory(),
            'reservation_date' => now()->toDateString(),
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays(fake()->numberBetween(1, 7))->toDateString(),
            'return_date' => nullable(),
        ];
    }

    /**
     * Reserva feita, mas a utilização ainda não começou.
     */
    public function reserved(): static
    {
        return $this->state(fn () => []);
    }

    /**
     * Reserva em curso: o equipamento está com o cliente.
     */
    public function inUse(): static
    {
        return $this->state(function () {
            $start = now()->subDays(fake()->numberBetween(1, 3));

            return [
                'reservation_date' => $start->copy()->subDays(fake()->numberBetween(1, 5))->toDateString(),
                'start_date' => $start->toDateString(),
                'end_date' => now()->addDays(fake()->numberBetween(1, 5))->toDateString(),
                'return_date' => null,
            ];
        });
    }

    /**
     * Reserva concluída: o equipamento já foi devolvido.
     */
    public function returned(): static
    {
        return $this->state(function () {
            $start = now()->subDays(fake()->numberBetween(10, 30));
            $end = $start->copy()->addDays(fake()->numberBetween(1, 7));

            return [
                'reservation_date' => $start->copy()->subDays(fake()->numberBetween(1, 5))->toDateString(),
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'return_date' => $end->toDateString(),
            ];
        });
    }
}
