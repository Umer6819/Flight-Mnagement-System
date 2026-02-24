<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\airplane;

class AirplaneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seatMap = [
            'rows' => 10,
            'cols' => 6,
            'seats' => $this->generateSeats(10, 6)
        ];

        airplane::firstOrCreate(
            ['tail_number' => 1001],
            [
                'model' => 'Boeing 737',
                'tail_number' => 1001,
                'seat_map' => $seatMap
            ]
        );

        airplane::firstOrCreate(
            ['tail_number' => 1002],
            [
                'model' => 'Airbus A320',
                'tail_number' => 1002,
                'seat_map' => $seatMap
            ]
        );

        airplane::firstOrCreate(
            ['tail_number' => 1003],
            [
                'model' => 'Boeing 787',
                'tail_number' => 1003,
                'seat_map' => $seatMap
            ]
        );
    }

    private function generateSeats($rows, $cols)
    {
        $seats = [];
        $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        
        for ($row = 1; $row <= $rows; $row++) {
            for ($col = 0; $col < $cols; $col++) {
                $seats[] = [
                    'id' => "{$row}{$letters[$col]}",
                    'label' => "{$row}{$letters[$col]}",
                    'row' => $row,
                    'number' => $letters[$col],
                    'available' => true
                ];
            }
        }
        
        return $seats;
    }
}

