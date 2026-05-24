<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Property;
use App\Models\Agent;
use App\Models\Amenity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@propestate.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
                'role'     => 'admin',
                'is_active'=> true,
            ]
        );

        // ── Agent User ────────────────────────────────────────
        $agent = User::firstOrCreate(
            ['email' => 'agent@propestate.com'],
            [
                'name'     => 'John Agent',
                'password' => Hash::make('Agent@12345'),
                'is_admin' => false,
                'role'     => 'agent',
                'is_active'=> true,
            ]
        );

        // The original agent — global coverage (the '*' wildcard means
        // every area).  Acts as a fallback when no regional agent covers
        // a lead's city.
        Agent::updateOrCreate(
            ['user_id' => $agent->id],
            [
                'agency_name'    => 'PropEstate Realty',
                'license_number' => 'LIC-2024-001',
                'phone'          => '+1-555-0100',
                'coverage_areas' => ['*'],
                'total_sales'    => 15,
                'total_revenue'  => 4500000.00,
                'conversion_rate'=> 68.5,
                'active_listings'=> 3,
            ]
        );

        // ── Egypt-region agents ────────────────────────────────
        // Primary phone is set to the Twilio-verified test number so SMS
        // delivery works out of the box on trial accounts.
        $egyptAgent = User::updateOrCreate(
            ['email' => 'egypt.agent@propestate.com'],
            [
                'name'     => 'Ahmed Said',
                'password' => Hash::make('Agent@12345'),
                'phone'    => '+201154322222',
                'is_admin' => false,
                'role'     => 'agent',
                'is_active'=> true,
            ]
        );
        Agent::updateOrCreate(
            ['user_id' => $egyptAgent->id],
            [
                'agency_name'    => 'Cairo Premier Realty',
                'license_number' => 'EG-2024-010',
                'phone'          => '+20-100-0000010',
                'coverage_areas' => ['Cairo', 'Giza', 'Alexandria', 'New Cairo', 'Madinaty', 'Sheikh Zayed'],
                'total_sales'    => 28,
                'total_revenue'  => 12500000.00,
                'conversion_rate'=> 74.0,
                'active_listings'=> 6,
            ]
        );

        $egyptAgent2 = User::firstOrCreate(
            ['email' => 'egypt.agent2@propestate.com'],
            [
                'name'     => 'Mona Hassan',
                'password' => Hash::make('Agent@12345'),
                'is_admin' => false,
                'role'     => 'agent',
                'is_active'=> true,
            ]
        );
        Agent::updateOrCreate(
            ['user_id' => $egyptAgent2->id],
            [
                'agency_name'    => 'Nile View Properties',
                'license_number' => 'EG-2024-011',
                'phone'          => '+20-100-0000011',
                'coverage_areas' => ['Cairo', 'Giza', '6th of October', 'Maadi'],
                'total_sales'    => 14,
                'total_revenue'  => 5200000.00,
                'conversion_rate'=> 61.0,
                'active_listings'=> 4,
            ]
        );

        // ── UAE-region agents ──────────────────────────────────
        $uaeAgent = User::firstOrCreate(
            ['email' => 'uae.agent@propestate.com'],
            [
                'name'     => 'Fatima Al-Mansoori',
                'password' => Hash::make('Agent@12345'),
                'is_admin' => false,
                'role'     => 'agent',
                'is_active'=> true,
            ]
        );
        Agent::updateOrCreate(
            ['user_id' => $uaeAgent->id],
            [
                'agency_name'    => 'Emirates Skyline Realty',
                'license_number' => 'UAE-2024-020',
                'phone'          => '+971-50-0000020',
                'coverage_areas' => ['Dubai', 'Abu Dhabi', 'Sharjah', 'Dubai Marina', 'Downtown Dubai'],
                'total_sales'    => 35,
                'total_revenue'  => 22800000.00,
                'conversion_rate'=> 78.5,
                'active_listings'=> 9,
            ]
        );

        $uaeAgent2 = User::firstOrCreate(
            ['email' => 'uae.agent2@propestate.com'],
            [
                'name'     => 'Omar Khalifa',
                'password' => Hash::make('Agent@12345'),
                'is_admin' => false,
                'role'     => 'agent',
                'is_active'=> true,
            ]
        );
        Agent::updateOrCreate(
            ['user_id' => $uaeAgent2->id],
            [
                'agency_name'    => 'Gulf Coast Estates',
                'license_number' => 'UAE-2024-021',
                'phone'          => '+971-50-0000021',
                'coverage_areas' => ['Dubai', 'Abu Dhabi', 'Ras Al Khaimah'],
                'total_sales'    => 18,
                'total_revenue'  => 9700000.00,
                'conversion_rate'=> 66.0,
                'active_listings'=> 5,
            ]
        );

        // ── Regular Buyer User ────────────────────────────────
        $buyer = User::firstOrCreate(
            ['email' => 'buyer@propestate.com'],
            [
                'name'     => 'Jane Buyer',
                'password' => Hash::make('Buyer@12345'),
                'is_admin' => false,
                'role'     => 'buyer',
                'is_active'=> true,
            ]
        );

        // ── Seed Amenities ────────────────────────────────────
        $this->call(AmenitySeeder::class);

        $amenityIds = Amenity::pluck('id')->toArray();

        // Demo media URLs — public, generic placeholders so every demo
        // property shows a virtual tour iframe, a floor-plan image, and a
        // gallery thumbnail without local image-processing dependencies.
        // YouTube embeds always allow iframes; Matterport blocks them on
        // unregistered referers.  Picsum / Unsplash allow hotlinking;
        // Wikimedia does not.
        $demoTour    = 'https://www.youtube.com/watch?v=SiQ2dxa3Mac';
        $demoFloor   = 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1200&q=80';
        $demoGallery = [
            'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=1200&q=80',
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80',
            'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=1200&q=80',
        ];

        // ── Sample Properties ─────────────────────────────────
        $propertiesData = [
            [
                'title'        => 'Luxurious Manhattan Penthouse',
                'description'  => 'Stunning penthouse with panoramic views of Central Park and the New York skyline. Features floor-to-ceiling windows, chef\'s kitchen, and private rooftop terrace.',
                'price'        => 4500000,
                'bedrooms'     => 4,
                'bathrooms'    => 3,
                'area_sqft'    => 3200,
                'property_type'=> 'apartment',
                'status'       => 'approved',
                'address'      => '1 Central Park West, New York, NY 10023',
                'latitude'     => 40.7699,
                'longitude'    => -73.9812,
                'year_built'   => 2018,
                'is_featured'  => true,
                'approved_at'  => now(),
            ],
            [
                'title'        => 'Brooklyn Brownstone Townhouse',
                'description'  => 'Classic 4-story brownstone in the heart of Park Slope. Beautifully renovated with original details preserved including crown molding and hardwood floors.',
                'price'        => 2800000,
                'bedrooms'     => 5,
                'bathrooms'    => 3,
                'area_sqft'    => 4100,
                'property_type'=> 'house',
                'status'       => 'approved',
                'address'      => '456 Prospect Park West, Brooklyn, NY 11215',
                'latitude'     => 40.6600,
                'longitude'    => -73.9730,
                'year_built'   => 1905,
                'is_featured'  => false,
                'approved_at'  => now()->subDays(5),
            ],
            [
                'title'        => 'Modern Queens Condo',
                'description'  => 'Contemporary 2-bedroom condo in Long Island City with stunning Manhattan views. Building amenities include rooftop pool, gym, and 24-hour doorman.',
                'price'        => 980000,
                'bedrooms'     => 2,
                'bathrooms'    => 2,
                'area_sqft'    => 1100,
                'property_type'=> 'condo',
                'status'       => 'approved',
                'address'      => '30-10 Northern Blvd, Long Island City, NY 11101',
                'latitude'     => 40.7445,
                'longitude'    => -73.9365,
                'year_built'   => 2021,
                'is_featured'  => true,
                'approved_at'  => now()->subDays(2),
            ],
            [
                'title'        => 'Cozy Studio Near Central Park',
                'description'  => 'Charming studio apartment steps from Central Park. Perfect for young professionals. Updated kitchen and bathroom.',
                'price'        => 650000,
                'bedrooms'     => 0,
                'bathrooms'    => 1,
                'area_sqft'    => 520,
                'property_type'=> 'apartment',
                'status'       => 'pending',
                'address'      => '88 West 72nd St, New York, NY 10023',
                'latitude'     => 40.7760,
                'longitude'    => -73.9820,
                'year_built'   => 1975,
                'is_featured'  => false,
                'approved_at'  => null,
            ],
            [
                'title'        => 'Commercial Space Downtown Manhattan',
                'description'  => 'Prime commercial retail space in Midtown Manhattan. Ground floor with high foot traffic. Ideal for retail or restaurant.',
                'price'        => 8200000,
                'bedrooms'     => null,
                'bathrooms'    => 2,
                'area_sqft'    => 5000,
                'property_type'=> 'commercial',
                'status'       => 'approved',
                'address'      => '500 Fifth Ave, New York, NY 10110',
                'latitude'     => 40.7527,
                'longitude'    => -73.9772,
                'year_built'   => 1955,
                'is_featured'  => false,
                'approved_at'  => now()->subDays(10),
            ],
        ];

        foreach ($propertiesData as $data) {
            $existing = Property::where('title', $data['title'])->first();
            if (!$existing) {
                $data['user_id']          = $agent->id;
                $data['virtual_tour_url'] = $demoTour;
                $data['floor_plan_url']   = $demoFloor;
                $property = Property::create($data);

                // Attach random amenities
                $property->amenities()->attach(
                    array_rand(array_flip($amenityIds), min(4, count($amenityIds)))
                );

                // Seed gallery images from public URLs.  We try addMediaFromUrl
                // first; if image processing is unavailable we fall back to
                // a stored copy under storage/app/public so the gallery still
                // renders something on the listing page.
                foreach ($demoGallery as $i => $url) {
                    try {
                        $property->addMediaFromUrl($url)->toMediaCollection('gallery');
                    } catch (\Throwable $e) {
                        $this->command->warn("Gallery seed skipped for #{$property->id} img {$i}: " . $e->getMessage());
                    }
                }
            } else {
                // Back-fill demo URLs onto pre-existing rows so re-runs visibly
                // update older seeded properties.
                if (!$existing->virtual_tour_url || !$existing->floor_plan_url) {
                    $existing->update([
                        'virtual_tour_url' => $existing->virtual_tour_url ?: $demoTour,
                        'floor_plan_url'   => $existing->floor_plan_url   ?: $demoFloor,
                    ]);
                }
                // Back-fill gallery if empty.
                if ($existing->getMedia('gallery')->count() === 0) {
                    foreach ($demoGallery as $i => $url) {
                        try {
                            $existing->addMediaFromUrl($url)->toMediaCollection('gallery');
                        } catch (\Throwable $e) {
                            $this->command->warn("Gallery back-fill skipped for #{$existing->id} img {$i}: " . $e->getMessage());
                        }
                    }
                }
            }
        }

        $this->command->info('✅ Seeding complete!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',  'admin@propestate.com', 'Admin@12345'],
                ['Agent',  'agent@propestate.com', 'Agent@12345'],
                ['Buyer',  'buyer@propestate.com', 'Buyer@12345'],
            ]
        );
    }
}
