<?php

namespace Tests\Unit;

use App\Models\Property;
use PHPUnit\Framework\TestCase;

class MortgageCalculationTest extends TestCase
{
    private function makeFakeProperty(float $price): Property
    {
        $p        = new Property();
        $p->price = $price;
        return $p;
    }

    // ── Monthly Payment ────────────────────────────────────────

    public function test_standard_mortgage_calculation(): void
    {
        $p = $this->makeFakeProperty(300000);
        // 20% down, 5% rate, 30 years
        $monthly = $p->calculateMonthlyPayment(20, 5, 30);
        // Loan = 240000, expected ≈ $1,288.37
        $this->assertEqualsWithDelta(1288.37, $monthly, 1.0);
    }

    public function test_zero_interest_rate(): void
    {
        $p = $this->makeFakeProperty(240000);
        // 0% interest, 0% down, 30 years → 240000 / 360 = 666.67
        $monthly = $p->calculateMonthlyPayment(0, 0, 30);
        $this->assertEqualsWithDelta(666.67, $monthly, 1.0);
    }

    public function test_balloon_payment_one_year(): void
    {
        $p = $this->makeFakeProperty(120000);
        // 0% down, 6% rate, 1 year (balloon)
        $monthly = $p->calculateMonthlyPayment(0, 6, 1);
        // Loan=120000, r=0.005, n=12 → ≈ $10,320
        $this->assertGreaterThan(10000, $monthly);
        $this->assertLessThan(11000, $monthly);
    }

    /**
     * Mirrors MortgageController balloon math: payment is calculated over
     * the full term (30y), but at the 7-year mark a lump sum equal to the
     * outstanding principal is owed.
     */
    public function test_balloon_lumpsum_after_short_term(): void
    {
        $loan        = 400000.0;
        $annualRate  = 5.0;
        $termYears   = 30;
        $balloonYr   = 7;
        $r           = ($annualRate / 100) / 12;
        $n           = $termYears * 12;
        $payment     = $loan * ($r * pow(1 + $r, $n)) / (pow(1 + $r, $n) - 1);

        $bal = $loan;
        for ($i = 1; $i <= $balloonYr * 12; $i++) {
            $interest  = $bal * $r;
            $principal = $payment - $interest;
            $bal      -= $principal;
        }

        // After 7 years on a 30y schedule, roughly $349K of $400K still owed.
        $this->assertGreaterThan(330000, $bal);
        $this->assertLessThan(360000, $bal);
    }

    public function test_full_down_payment_zero_loan(): void
    {
        $p = $this->makeFakeProperty(500000);
        // 100% down → loanAmount = 0
        $monthly = $p->calculateMonthlyPayment(100, 5, 30);
        $this->assertEquals(0, $monthly);
    }

    public function test_large_property_price(): void
    {
        $p       = $this->makeFakeProperty(5000000);
        $monthly = $p->calculateMonthlyPayment(20, 4.5, 30);
        // Should be a large positive number
        $this->assertGreaterThan(20000, $monthly);
    }

    // ── ROI ────────────────────────────────────────────────────

    public function test_roi_calculation_positive(): void
    {
        $p   = $this->makeFakeProperty(400000);
        $roi = $p->calculateROI(20, 2500); // $2500/mo rent
        // Annual rent = 30000; mortgage ≈ 1717*12 = 20604; cashflow ≈ 9396; down=80000
        // ROI ≈ 11.7%
        $this->assertGreaterThan(5, $roi);
    }

    public function test_roi_is_zero_when_no_down_payment(): void
    {
        $p   = $this->makeFakeProperty(200000);
        $roi = $p->calculateROI(0, 1000);
        $this->assertEquals(0, $roi);
    }

    // ── Price Per Sqft ─────────────────────────────────────────

    public function test_price_per_sqft_calculation(): void
    {
        $p            = $this->makeFakeProperty(300000);
        $p->area_sqft = 1500;
        $this->assertEquals(200, $p->price_per_sqft);
    }

    public function test_price_per_sqft_zero_area_safe(): void
    {
        $p            = $this->makeFakeProperty(300000);
        $p->area_sqft = 0;
        $this->assertEquals(0, $p->price_per_sqft);
    }
}
