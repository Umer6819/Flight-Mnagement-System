<?php

namespace Database\Seeders;

use App\Models\flight;
use App\Models\airplane;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get airplanes (should be seeded first)
        $airplanes = airplane::all();
        
        if ($airplanes->isEmpty()) {
            $this->call(AirplaneSeeder::class);
            $airplanes = airplane::all();
        }

        $airplaneIds = $airplanes->pluck('id')->toArray();

        // Create sample flights with future departure times
        flight::firstOrCreate(
            ['flight_number' => 'UA101'],
            [
                'airplane_id' => $airplaneIds[0] ?? 1,
                'origin' => 'New York',
                'destination' => 'Los Angeles',
                'departure_time' => Carbon::now()->addHours(2),
                'arrival_time' => Carbon::now()->addHours(7),
                'base_price' => 299.99,
                'status' => 'scheduled'
            ]
        );

        flight::firstOrCreate(
            ['flight_number' => 'AA202'],
            [
                'airplane_id' => $airplaneIds[1] ?? 2,
                'origin' => 'Chicago',
                'destination' => 'Miami',
                'departure_time' => Carbon::now()->addDays(1),
                'arrival_time' => Carbon::now()->addDays(1)->addHours(3),
                'base_price' => 199.99,
                'status' => 'scheduled'
            ]
        );

        flight::firstOrCreate(
            ['flight_number' => 'DL303'],
            [
                'airplane_id' => $airplaneIds[2] ?? 3,
                'origin' => 'San Francisco',
                'destination' => 'Seattle',
                'departure_time' => Carbon::now()->addHours(12),
                'arrival_time' => Carbon::now()->addHours(15),
                'base_price' => 149.99,
                'status' => 'scheduled'
            ]
        );

        flight::firstOrCreate(
            ['flight_number' => 'SW404'],
            [
                'airplane_id' => $airplaneIds[0] ?? 1,
                'origin' => 'Dallas',
                'destination' => 'Denver',
                'departure_time' => Carbon::now()->addHours(24),
                'arrival_time' => Carbon::now()->addHours(27),
                'base_price' => 129.99,
                'status' => 'scheduled'
            ]
        );

        flight::firstOrCreate(
            ['flight_number' => 'BA505'],
            [
                'airplane_id' => $airplaneIds[1] ?? 2,
                'origin' => 'Boston',
                'destination' => 'Atlanta',
                'departure_time' => Carbon::now()->addDays(2),
                'arrival_time' => Carbon::now()->addDays(2)->addHours(2),
                'base_price' => 189.99,
                'status' => 'scheduled'
            ]
        );
    }
}

