

<?php $__env->startSection('title', 'Analytics'); ?>

<?php $__env->startSection('styles'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <h2 class="mb-4">Analytics Dashboard</h2>

        <!-- Growth Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Year-over-Year Growth</h6>
                        <h3><?php echo e($leadsGrowth > 0 ? '+' : ''); ?><?php echo e($leadsGrowth); ?>%</h3>
                        <small><?php echo e($lastYearLeads); ?> → <?php echo e($currentYearLeads); ?> leads</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Average Response Time</h6>
                        <h3><?php echo e(round($avgResponseTime, 1)); ?> hours</h3>
                        <small>Time to contact leads</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Overall Conversion Rate</h6>
                        <h3>
                            <?php
                                $totalLeads = array_sum(array_column($monthlyData ?? [], 'leads'));
                                $totalClosed = array_sum(array_column($monthlyData ?? [], 'closed'));
                                $overallRate = $totalLeads > 0 ? round(($totalClosed / $totalLeads) * 100, 1) : 0;
                            ?>
                            <?php echo e($overallRate); ?>%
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
                        <?php
                            $bestType = collect($revenueByType)->sortDesc()->keys()->first();
                            $bestRevenue = $revenueByType[$bestType] ?? 0;
                        ?>
                        <p class="text-success">🏆 <?php echo e(ucfirst($bestType)); ?> properties generate
                            $<?php echo e(number_format($bestRevenue, 2)); ?> in commission</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Best Day for Leads</h6>
                        <?php
                            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                            $bestDay = $weeklyActivity ? $days[array_search(max($weeklyActivity), $weeklyActivity)] : 'N/A';
                        ?>
                        <p class="text-info">📅 <?php echo e($bestDay); ?> is your most active day for new leads</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <h6>Recommendations</h6>
                        <ul>
                            <?php if($avgResponseTime > 24): ?>
                                <li class="text-warning">⚠️ Your response time is over 24 hours. Try to respond to leads faster
                                    to increase conversion.</li>
                            <?php endif; ?>
                            <?php if($overallRate < 20): ?>
                                <li class="text-warning">⚠️ Your conversion rate is below 20%. Consider improving your follow-up
                                    process.</li>
                            <?php endif; ?>
                            <?php if($pipeline['new'] > $pipeline['contacted'] * 2): ?>
                                <li class="text-info">💡 You have many new leads. Make sure to contact them within 24 hours.
                                </li>
                            <?php endif; ?>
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
                    <?php echo e($leadSources['website']); ?>,
                    <?php echo e($leadSources['referral']); ?>,
                    <?php echo e($leadSources['social_media']); ?>,
                        <?php echo e($leadSources['other']); ?>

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
                    <?php echo e($revenueByType['house']); ?>,
                    <?php echo e($revenueByType['apartment']); ?>,
                    <?php echo e($revenueByType['condo']); ?>,
                    <?php echo e($revenueByType['land']); ?>,
                        <?php echo e($revenueByType['commercial']); ?>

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
                    data: <?php echo e(json_encode($weeklyActivity)); ?>,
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/dashboard/analytics.blade.php ENDPATH**/ ?>