<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(4);

        return [
            'user_id'       => \App\Models\User::factory(),
            'title'         => $title,
            'slug'          => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'description'   => $this->faker->paragraphs(3, true),
            'price'         => $this->faker->numberBetween(100000, 5000000),
            'bedrooms'      => $this->faker->numberBetween(1, 6),
            'bathrooms'     => $this->faker->numberBetween(1, 4),
            'area_sqft'     => $this->faker->numberBetween(500, 5000),
            'property_type' => $this->faker->randomElement(['house', 'apartment', 'condo', 'land', 'commercial']),
            'listing_type'  => $this->faker->randomElement(['sale', 'rent']),
            'status'        => 'approved',
            'address'       => $this->faker->address,
            'latitude'      => $this->faker->latitude(40.5, 41.0),
            'longitude'     => $this->faker->longitude(-74.2, -73.7),
            'year_built'    => $this->faker->numberBetween(1950, 2024),
            'is_featured'   => $this->faker->boolean(20),
            'views_count'   => $this->faker->numberBetween(0, 500),
            'approved_at'   => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'      => 'pending',
            'approved_at' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'           => 'rejected',
            'rejection_notes'  => $this->faker->sentence(),
            'approved_at'      => null,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
