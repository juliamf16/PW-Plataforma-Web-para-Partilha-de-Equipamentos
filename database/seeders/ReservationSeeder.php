<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Record;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = User::where('type', 'Client')->get();
        $equipments = Equipment::all();

        if ($clients->isEmpty() || $equipments->isEmpty()) {
            $this->command->warn('Não existem utilizadores ou equipamentos!');
            return;
        }

        // 5 por utilizar, 3 em curso e 8 já devolvidas
        $this->createReservations(Reservation::factory()->reserved(), 'Reserved', 5, $clients, $equipments);
        $this->createReservations(Reservation::factory()->inUse(), 'In use', 3, $clients, $equipments);
        $this->createReservations(Reservation::factory()->returned(), 'Returned', 8, $clients, $equipments);
    }

    /**
     * Cria várias reservas com o mesmo estado, os seus equipamentos e o registo (record).
     */
    private function createReservations($factory, string $recordType, int $count, Collection $clients, Collection $equipments): void
    {
        $factory
            ->count($count)
            ->state(fn () => ['user_id' => $clients->random()->id])
            ->create()
            ->each(function (Reservation $reservation) use ($equipments, $recordType) {
                // 1 a 3 equipamentos por reserva
                $reservation->equipments()->attach(
                    $equipments->random(min(rand(1, 3), $equipments->count()))->pluck('id')
                );

                Record::create([
                    'reservation_id' => $reservation->id,
                    'type' => $recordType,
                ]);
            });
    }
}
