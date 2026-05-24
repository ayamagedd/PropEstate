<?php

namespace Tests\Unit;

use App\Http\Controllers\PropertyController;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class GeospatialTest extends TestCase
{
    private function callPointInPolygon(float $lat, float $lng, array $polygon): bool
    {
        $controller = new PropertyController();
        $reflection = new ReflectionClass($controller);
        $method     = $reflection->getMethod('pointInPolygon');
        $method->setAccessible(true);
        return $method->invokeArgs($controller, [$lat, $lng, $polygon]);
    }

    private function squarePolygon(): array
    {
        // A square: (40, -74) to (41, -73)
        return [
            ['lat' => 40.0, 'lng' => -74.0],
            ['lat' => 40.0, 'lng' => -73.0],
            ['lat' => 41.0, 'lng' => -73.0],
            ['lat' => 41.0, 'lng' => -74.0],
        ];
    }

    public function test_point_clearly_inside_polygon(): void
    {
        $polygon = $this->squarePolygon();
        $inside  = $this->callPointInPolygon(40.5, -73.5, $polygon);
        $this->assertTrue($inside, 'Center point should be inside the square');
    }

    public function test_point_clearly_outside_polygon(): void
    {
        $polygon = $this->squarePolygon();
        $outside = $this->callPointInPolygon(42.0, -75.0, $polygon);
        $this->assertFalse($outside, 'Point far away should be outside the square');
    }

    public function test_point_just_outside_edge(): void
    {
        $polygon = $this->squarePolygon();
        // Just west of western edge
        $outside = $this->callPointInPolygon(40.5, -74.01, $polygon);
        $this->assertFalse($outside);
    }

    public function test_point_just_inside_edge(): void
    {
        $polygon = $this->squarePolygon();
        // Just inside western edge
        $inside = $this->callPointInPolygon(40.5, -73.99, $polygon);
        $this->assertTrue($inside);
    }

    public function test_triangular_polygon(): void
    {
        $triangle = [
            ['lat' => 0.0, 'lng' => 0.0],
            ['lat' => 0.0, 'lng' => 2.0],
            ['lat' => 2.0, 'lng' => 1.0],
        ];

        $this->assertTrue($this->callPointInPolygon(0.5, 1.0, $triangle));
        $this->assertFalse($this->callPointInPolygon(1.5, 0.5, $triangle));
    }

    public function test_concave_polygon(): void
    {
        // L-shaped polygon
        $l = [
            ['lat' => 0.0, 'lng' => 0.0],
            ['lat' => 0.0, 'lng' => 3.0],
            ['lat' => 1.0, 'lng' => 3.0],
            ['lat' => 1.0, 'lng' => 1.0],
            ['lat' => 2.0, 'lng' => 1.0],
            ['lat' => 2.0, 'lng' => 0.0],
        ];

        // Inside the lower-left block
        $this->assertTrue($this->callPointInPolygon(0.5, 0.5, $l));
        // Inside the right arm
        $this->assertTrue($this->callPointInPolygon(0.5, 2.5, $l));
        // In the notch (should be outside)
        $this->assertFalse($this->callPointInPolygon(1.5, 2.0, $l));
    }
}
