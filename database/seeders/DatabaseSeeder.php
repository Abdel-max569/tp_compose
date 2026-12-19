<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@maisonnova.fr'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
            ]
        );

        $rooms = [
            [
                'number' => '101',
                'name' => 'Chambre Jardin',
                'type' => 'simple',
                'capacity' => 1,
                'price_per_night' => 75.00,
                'status' => 'available',
                'description' => 'Chambre calme avec vue sur le jardin intérieur.',
            ],
            [
                'number' => '102',
                'name' => 'Chambre Côté Cour',
                'type' => 'double',
                'capacity' => 2,
                'price_per_night' => 110.00,
                'status' => 'occupied',
                'description' => 'Grande chambre double, lumineuse et confortable.',
            ],
            [
                'number' => '201',
                'name' => 'Suite Terrasse',
                'type' => 'suite',
                'capacity' => 3,
                'price_per_night' => 180.00,
                'status' => 'available',
                'description' => 'Suite spacieuse avec coin salon et terrasse privée.',
            ],
            [
                'number' => '202',
                'name' => 'Chambre Familiale',
                'type' => 'double',
                'capacity' => 4,
                'price_per_night' => 145.00,
                'status' => 'maintenance',
                'description' => 'Idéale pour les familles, actuellement en rénovation légère.',
            ],
        ];

        foreach ($rooms as $roomData) {
            Room::updateOrCreate(['number' => $roomData['number']], $roomData);
        }

        $room102 = Room::where('number', '102')->first();
        $room201 = Room::where('number', '201')->first();

        if ($room102) {
            Reservation::updateOrCreate(
                ['guest_name' => 'Claire Martin', 'room_id' => $room102->id, 'check_in' => now()->subDay()->toDateString()],
                [
                    'guest_phone' => '06 45 12 78 90',
                    'check_out' => now()->addDays(2)->toDateString(),
                    'status' => 'confirmed',
                    'notes' => 'Arrivée tardive prévue vers 21h.',
                ]
            );
        }

        if ($room201) {
            Reservation::updateOrCreate(
                ['guest_name' => 'Julien Bernard', 'room_id' => $room201->id, 'check_in' => now()->addDays(3)->toDateString()],
                [
                    'guest_phone' => '07 12 33 45 67',
                    'check_out' => now()->addDays(6)->toDateString(),
                    'status' => 'pending',
                    'notes' => 'Demande un lit bébé.',
                ]
            );
        }
    }
}
