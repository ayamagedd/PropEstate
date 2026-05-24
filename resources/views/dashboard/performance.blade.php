@extends('layouts.app')

@section('title', 'Performance Metrics')

@section('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Performance Dashboard</h2>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Leads (12 months)</h6>
                        <h3>{{ array_sum(array_column($monthlyData, 'leads')) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Closed Deals</h6>
                        <h3>{{ array_sum(array_column($monthlyData, 'closed')) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Total Revenue</h6>
                        <h3>${{ number_format(array_sum(array_column($monthlyData, 'revenue')), 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Task Completion</h6>
                        <h3>{{ $taskCompletionRate }}%</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Performance Chart -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Monthly Performance (Last 12 Months)</h5>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="100"></canvas>
            </div>
        </div>

        <div class="row">
            <!-- Pipeline Stages -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Lead Pipeline</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="pipelineChart" height="250"></canvas>
                        <div class="mt-3">
                            @foreach($pipeline as $stage => $count)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>{{ ucfirst($stage) }}</span>
                                    <div class="progress flex-grow-1 mx-2" style="height: 20px;">
                                        <div class="progress-bar bg-{{ $stage == 'closed' ? 'success' : ($stage == 'lost' ? 'danger' : 'info') }}"
                                            style="width: {{ max($pipeline) > 0 ? ($count / max($pipeline)) * 100 : 0 }}%">
                                            {{ $count }}
                                        </div>
                                    </div>
                                    <span class="badge bg-secondary">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance by Property Type -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Performance by Property Type</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Leads</th>
                                        <th>Closed</th>
                                        <th>Conversion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($performanceByType as $type)
                                        <tr>
                                            <td>{{ $type['type'] }}</td>
                                            <td>{{ $type['leads'] }}</td>
                                            <td>{{ $type['closed'] }}</td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success"
                                                        style="width: {{ $type['conversion'] }}%">
                                                        {{ $type['conversion'] }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performing Properties -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Top Performing Properties</h5>
            </div>
            <div class="card-body">
                @if($topProperties->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Total Leads</th>
                                    <th>Total Value</th>
                                    <th>Commission</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProperties as $property)
                                    <tr>
                                        <td>{{ \Str::limit($property->title, 40) }}</td>
                                        <td>{{ $property->leads_count }}</td>
                                        <td>${{ number_format($property->total_value ?? 0, 2) }}</td>
                                        <td>${{ number_format(($property->total_value ?? 0) * 0.03, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No properties yet.</p>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Monthly Performance Chart
        const ctx = document.getElementById('performanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyData, 'month')) !!},
                datasets: [
                    {
                        label: 'Leads',
                        data: {!! json_encode(array_column($monthlyData, 'leads')) !!},
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        tension: 0.1,
                        fill: true
                    },
                    {
                        label: 'Closed Deals',
                        data: {!! json_encode(array_column($monthlyData, 'closed')) !!},
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.1,
                        fill: true
                    },
                    {
                        label: 'Revenue ($)',
                        data: {!! json_encode(array_column($monthlyData, 'revenue')) !!},
                        borderColor: 'rgb(255, 159, 64)',
                        backgroundColor: 'rgba(255, 159, 64, 0.1)',
                        tension: 0.1,
                        fill: true,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        title: {
                            display: true,
                            text: 'Count'
                        }
                    },
                    y1: {
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Revenue ($)'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });

        // Pipeline Chart
        const pipelineCtx = document.getElementById('pipelineChart').getContext('2d');
        new Chart(pipelineCtx, {
            type: 'doughnut',
            data: {
                labels: ['New', 'Contacted', 'Viewing', 'Negotiation', 'Closed', 'Lost'],
                datasets: [{
                    data: [
                    {{ $pipeline['new'] }},
                    {{ $pipeline['contacted'] }},
                    {{ $pipeline['viewing'] }},
                    {{ $pipeline['negotiation'] }},
                    {{ $pipeline['closed'] }},
                        {{ $pipeline['lost'] }}
                    ],
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ]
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
    </script>
@endsection