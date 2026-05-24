<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            'Swimming Pool',
            'Gym / Fitness Center',
            'Parking Garage',
            'Garden / Yard',
            'Security System',
            'Central AC',
            'Fireplace',
            'Balcony / Terrace',
            'Elevator',
            'Smart Home System',
            '24-Hour Doorman',
            'Rooftop Deck',
            'Storage Unit',
            'Pet-Friendly',
            'Laundry In-Unit',
            'EV Charging',
            'Concierge Service',
            'Bike Storage',
        ];

        foreach ($amenities as $name) {
            Amenity::firstOrCreate(['name' => $name]);
        }
    }
}
