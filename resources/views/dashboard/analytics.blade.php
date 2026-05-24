@extends('layouts.app')

@section('title', 'Analytics')

@section('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Analytics Dashboard</h2>

        <!-- Growth Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Year-over-Year Growth</h6>
                        <h3>{{ $leadsGrowth > 0 ? '+' : '' }}{{ $leadsGrowth }}%</h3>
                        <small>{{ $lastYearLeads }} → {{ $currentYearLeads }} leads</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Average Response Time</h6>
                        <h3>{{ round($avgResponseTime, 1) }} hours</h3>
                        <small>Time to contact leads</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Overall Conversion Rate</h6>
                        <h3>
                            @php
                                $totalLeads = array_sum(array_column($monthlyData ?? [], 'leads'));
                                $totalClosed = array_sum(array_column($monthlyData ?? [], 'closed'));
                                $overallRate = $totalLeads > 0 ? round(($totalClosed / $totalLeads) * 100, 1) : 0;
                            @endphp
                            {{ $overallRate }}%
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Lead Sources -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Lead Sources</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="sourceChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            <!-- Revenue by Property Type -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Revenue by Property Type</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weekly Activity -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Weekly Activity (Leads by Day)</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" height="100"></canvas>
            </div>
        </div>

        <!-- Insights -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>Key Insights & Recommendations</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Top Performing Property Type</h6>
                        @php
                            $bestType = collect($revenueByType)->sortDesc()->keys()->first();
                            $bestRevenue = $revenueByType[$bestType] ?? 0;
                        @endphp
                        <p class="text-success">🏆 {{ ucfirst($bestType) }} properties generate
                            ${{ number_format($bestRevenue, 2) }} in commission</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Best Day for Leads</h6>
                        @php
                            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                            $bestDay = $weeklyActivity ? $days[array_search(max($weeklyActivity), $weeklyActivity)] : 'N/A';
                        @endphp
                        <p class="text-info">📅 {{ $bestDay }} is your most active day for new leads</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <h6>Recommendations</h6>
                        <ul>
                            @if($avgResponseTime > 24)
                                <li class="text-warning">⚠️ Your response time is over 24 hours. Try to respond to leads faster
                                    to increase conversion.</li>
                            @endif
                            @if($overallRate < 20)
                                <li class="text-warning">⚠️ Your conversion rate is below 20%. Consider improving your follow-up
                                    process.</li>
                            @endif
                            @if($pipeline['new'] > $pipeline['contacted'] * 2)
                                <li class="text-info">💡 You have many new leads. Make sure to contact them within 24 hours.
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Lead Sources Chart
        const sourceCtx = document.getElementById('sourceChart').getContext('2d');
        new Chart(sourceCtx, {
            type: 'pie',
            data: {
                labels: ['Website', 'Referral', 'Social Media', 'Other'],
                datasets: [{
                    data: [
                    {{ $leadSources['website'] }},
                    {{ $leadSources['referral'] }},
                    {{ $leadSources['social_media'] }},
                        {{ $leadSources['other'] }}
                    ],
                    backgroundColor: ['#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Revenue by Type Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['House', 'Apartment', 'Condo', 'Land', 'Commercial'],
                datasets: [{
                    label: 'Commission ($)',
                    data: [
                    {{ $revenueByType['house'] }},
                    {{ $revenueByType['apartment'] }},
                    {{ $revenueByType['condo'] }},
                    {{ $revenueByType['land'] }},
                        {{ $revenueByType['commercial'] }}
                    ],
                    backgroundColor: '#36A2EB'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Commission ($)'
                        }
                    }
                }
            }
        });

        // Weekly Activity Chart
        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Number of Leads',
                    data: {{ json_encode($weeklyActivity) }},
                    borderColor: '#FF6384',
                    backgroundColor: 'rgba(255, 99, 132, 0.1)',
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Leads'
                        }
                    }
                }
            }
        });
    </script>
@endsection