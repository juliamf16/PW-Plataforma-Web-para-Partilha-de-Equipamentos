<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Record;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('type', 'Client')->get();
        $equipment = Equipment::all();

        if ($user->isEmpty() || $equipment->isEmpty()) {
            $this->command->warn('Não existem utilizadores ou equipamentos!');
            return;
        }

        $plan = [
            ['reserved', 'Reserved', 5],
            ['inUse', 'In use', 3],
            ['returned', 'Returned', 8],
        ];

        foreach ($plan as [$state, $recordType, $count]) {
            for ($i = 0; $i < $count; $i++) {
                $reservation = Reservation::factory()
                    ->{$state}()
                    ->create(['user_id' => $user->random()->id]);

                // 1 a 3 equipamentos por reserva
                $reservation->equipments()->attach(
                    $equipment->random(min(rand(1, 3), $equipment->count()))->pluck('id')
                );

                Record::create([
                    'reservation_id' => $reservation->id,
                    'type' => $recordType,
                ]);
            }
        }
    }
}
