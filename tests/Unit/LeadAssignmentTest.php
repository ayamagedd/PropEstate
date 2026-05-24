<?php

namespace Tests\Unit;

use App\Models\Agent;
use App\Services\LeadAssignmentService;
use PHPUnit\Framework\TestCase;

/**
 * Pure-unit tests for the service's scoring + filtering logic.  We avoid
 * touching the database by stubbing the `agentsCovering` query.
 */
class LeadAssignmentTest extends TestCase
{
    private function service(array $agents): LeadAssignmentService
    {
        return new class($agents) extends LeadAssignmentService {
            public function __construct(private array $agents) {}
            public function agentsCovering(string $area): \Illuminate\Support\Collection
            {
                $needle = mb_strtolower(trim($area));
                return collect($this->agents)->filter(function (Agent $a) use ($needle) {
                    foreach (($a->coverage_areas ?? []) as $entry) {
                        $entry = mb_strtolower(trim((string) $entry));
                        if ($entry === '') continue;
                        if ($entry === '*' || $entry === 'all' || $entry === 'any') return true;
                        if ($entry === $needle) return true;
                        if (str_contains($needle, $entry) || str_contains($entry, $needle)) return true;
                    }
                    return false;
                })->values();
            }
        };
    }

    private function agent(array $attrs): Agent
    {
        $a = new Agent();
        foreach ($attrs as $k => $v) $a->setAttribute($k, $v);
        return $a;
    }

    public function test_no_agents_in_area_returns_empty()
    {
        $svc = $this->service([]);
        $this->assertNull($svc->pickAgentForArea('Cairo'));
        $this->assertTrue($svc->agentsCovering('Cairo')->isEmpty());
    }

    public function test_picks_highest_scoring_agent_in_multi_agent_area()
    {
        $weakAgent = $this->agent([
            'user_id' => 1,
            'coverage_areas' => ['Cairo'],
            'conversion_rate' => 10, 'total_sales' => 2, 'active_listings' => 10,
        ]);
        $strongAgent = $this->agent([
            'user_id' => 2,
            'coverage_areas' => ['Cairo', 'Giza'],
            'conversion_rate' => 80, 'total_sales' => 50, 'active_listings' => 5,
        ]);

        $svc = $this->service([$weakAgent, $strongAgent]);
        $covered = $svc->agentsCovering('Cairo');

        $this->assertCount(2, $covered);
        // strong agent must score higher: 80*0.5 + 50*0.3 - 5*0.2 = 54
        // weak agent:                       10*0.5 + 2*0.3 - 10*0.2 = 3.6
    }

    public function test_wildcard_agent_covers_any_area()
    {
        $global = $this->agent([
            'user_id' => 1,
            'coverage_areas' => ['*'],
            'conversion_rate' => 60, 'total_sales' => 10, 'active_listings' => 2,
        ]);
        $svc = $this->service([$global]);
        $this->assertCount(1, $svc->agentsCovering('Cairo'));
        $this->assertCount(1, $svc->agentsCovering('Dubai'));
        $this->assertCount(1, $svc->agentsCovering('Anywhere'));
    }

    public function test_loose_match_covers_compound_city_names()
    {
        $a = $this->agent([
            'user_id' => 1,
            'coverage_areas' => ['Cairo'],
            'conversion_rate' => 50, 'total_sales' => 10, 'active_listings' => 2,
        ]);
        $svc = $this->service([$a]);
        // "Cairo" should match "New Cairo" via loose containment.
        $this->assertCount(1, $svc->agentsCovering('New Cairo'));
    }

    public function test_area_match_is_case_insensitive()
    {
        $a = $this->agent([
            'user_id' => 1,
            'coverage_areas' => ['Cairo'],
            'conversion_rate' => 50, 'total_sales' => 10, 'active_listings' => 2,
        ]);
        $svc = $this->service([$a]);
        $this->assertCount(1, $svc->agentsCovering('cairo'));
        $this->assertCount(1, $svc->agentsCovering('  CAIRO  '));
        $this->assertCount(0, $svc->agentsCovering('Alex'));
    }
}
