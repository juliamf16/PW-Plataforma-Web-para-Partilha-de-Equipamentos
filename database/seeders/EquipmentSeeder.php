<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipments = [
            // Sound System
            ['name' => 'Sistema de som portátil', 'description' => 'Coluna amplificada com Bluetooth e entrada para microfone.', 'type' => 'Sound System', 'reservartion_price' => 25.00],
            ['name' => 'Microfone sem fios',      'description' => 'Microfone de mão sem fios com recetor e alcance de 50 metros.', 'type' => 'Sound System', 'reservartion_price' => 12.00],
            ['name' => 'Mesa de mistura',         'description' => 'Mesa de mistura analógica de 8 canais.', 'type' => 'Sound System', 'reservartion_price' => 30.00],

            // Video System
            ['name' => 'Projetor Full HD',        'description' => 'Projetor com resolução 1920x1080, HDMI e 3500 lúmens.', 'type' => 'Video System', 'reservartion_price' => 35.00],
            ['name' => 'Ecrã de projeção',        'description' => 'Ecrã de projeção com tripé e 2 metros de largura.', 'type' => 'Video System', 'reservartion_price' => 10.00],
            ['name' => 'Câmara de vídeo',         'description' => 'Câmara de vídeo Full HD com tripé incluído.', 'type' => 'Video System', 'reservartion_price' => 40.00],

            // Light System
            ['name' => 'Projetor de luz LED',     'description' => 'Projetor LED RGB com controlo DMX e modos automáticos.', 'type' => 'Light System', 'reservartion_price' => 18.00],
            ['name' => 'Bola de espelhos',        'description' => 'Bola de espelhos com motor rotativo para ambientes de festa.', 'type' => 'Light System', 'reservartion_price' => 8.00],
            ['name' => 'Kit de iluminação de palco', 'description' => 'Conjunto de 4 projetores LED com suporte e controlador.', 'type' => 'Light System', 'reservartion_price' => 45.00],

            // Other
            ['name' => 'Extensão elétrica 10 m',  'description' => 'Extensão elétrica com 6 tomadas e proteção contra sobrecarga.', 'type' => 'Other', 'reservartion_price' => 3.00],
        ];

        foreach ($equipments as $equipment) {
            Equipment::create($equipment);
        }
    }
}
