<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Lead;
use App\Models\Property;
use App\Models\User;

/**
 * Routes leads to agents based on service-area coverage.
 *
 * The property owner is always the primary lead recipient.  When several
 * agents cover the same area, this service picks the best "secondary" agent
 * (or, for general/area-only enquiries, the primary) using a weighted score:
 *
 *     score = conversion_rate * 0.5 + total_sales * 0.3 - active_listings * 0.2
 *
 * which favours agents who close leads, have a track record, and aren't
 * already overloaded with active listings.
 */
class LeadAssignmentService
{
    /**
     * Find all agents whose coverage_areas include the given area (city /
     * region string).  Comparison is case-insensitive.
     */
    public function agentsCovering(string $area): \Illuminate\Support\Collection
    {
        $needle = mb_strtolower(trim($area));
        if ($needle === '') {
            return collect();
        }

        return Agent::query()
            ->whereNotNull('coverage_areas')
            ->get()
            ->filter(function (Agent $agent) use ($needle) {
                foreach (($agent->coverage_areas ?? []) as $a) {
                    $entry = mb_strtolower(trim((string) $a));
                    if ($entry === '') continue;
                    // '*' means the agent covers every area (global fallback).
                    if ($entry === '*' || $entry === 'all' || $entry === 'any') {
                        return true;
                    }
                    // Exact match — "Cairo" matches "Cairo".
                    if ($entry === $needle) return true;
                    // Loose match — "Cairo" matches "New Cairo, EG" too.
                    if (str_contains($needle, $entry) || str_contains($entry, $needle)) {
                        return true;
                    }
                }
                return false;
            })
            ->values();
    }

    /**
     * Pick the best agent for an area (used when a lead has no specific
     * property, e.g. "I'm looking for something in Cairo").
     */
    public function pickAgentForArea(string $area): ?User
    {
        $agents = $this->agentsCovering($area);
        if ($agents->isEmpty()) {
            return null;
        }

        $best = $agents->sortByDesc(fn (Agent $a) => $this->score($a))->first();
        return $best?->user;
    }

    /**
     * Resolve secondary recipients for a property-specific lead — all agents
     * covering the property's area, except the listing owner.  These can be
     * pinged for backup follow-up when the primary owner is unresponsive.
     */
    public function secondaryAgentsForProperty(Property $property): \Illuminate\Support\Collection
    {
        $area = $this->extractArea($property);
        if (!$area) {
            return collect();
        }

        return $this->agentsCovering($area)
            ->filter(fn (Agent $a) => $a->user_id !== $property->user_id)
            ->sortByDesc(fn (Agent $a) => $this->score($a))
            ->values();
    }

    /**
     * Best-effort city/area extraction from a property's address.  The
     * address column is free-text, so we take the last non-empty
     * comma-separated segment as a heuristic ("123 Main St, Cairo, EG" → "EG"
     * or "Cairo" depending on shape; callers may also supply an explicit
     * area).
     */
    protected function extractArea(Property $property): ?string
    {
        $address = (string) ($property->address ?? '');
        $parts = array_values(array_filter(array_map('trim', explode(',', $address))));
        if (empty($parts)) {
            return null;
        }
        // Heuristic: city is usually the second-to-last segment when a country
        // is present, otherwise the last segment.
        if (count($parts) >= 2) {
            return $parts[count($parts) - 2];
        }
        return $parts[0];
    }

    protected function score(Agent $a): float
    {
        return (float) $a->conversion_rate * 0.5
             + (float) $a->total_sales     * 0.3
             - (float) $a->active_listings * 0.2;
    }
}
