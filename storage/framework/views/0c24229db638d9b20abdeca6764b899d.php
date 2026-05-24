

<?php $__env->startSection('title', 'Performance Metrics'); ?>

<?php $__env->startSection('styles'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <h2 class="mb-4">Performance Dashboard</h2>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Leads (12 months)</h6>
                        <h3><?php echo e(array_sum(array_column($monthlyData, 'leads'))); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Closed Deals</h6>
                        <h3><?php echo e(array_sum(array_column($monthlyData, 'closed'))); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Total Revenue</h6>
                        <h3>$<?php echo e(number_format(array_sum(array_column($monthlyData, 'revenue')), 2)); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Task Completion</h6>
                        <h3><?php echo e($taskCompletionRate); ?>%</h3>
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
                            <?php $__currentLoopData = $pipeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><?php echo e(ucfirst($stage)); ?></span>
                                    <div class="progress flex-grow-1 mx-2" style="height: 20px;">
                                        <div class="progress-bar bg-<?php echo e($stage == 'closed' ? 'success' : ($stage == 'lost' ? 'danger' : 'info')); ?>"
                                            style="width: <?php echo e(max($pipeline) > 0 ? ($count / max($pipeline)) * 100 : 0); ?>%">
                                            <?php echo e($count); ?>

                                        </div>
                                    </div>
                                    <span class="badge bg-secondary"><?php echo e($count); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                    <?php $__currentLoopData = $performanceByType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($type['type']); ?></td>
                                            <td><?php echo e($type['leads']); ?></td>
                                            <td><?php echo e($type['closed']); ?></td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success"
                                                        style="width: <?php echo e($type['conversion']); ?>%">
                                                        <?php echo e($type['conversion']); ?>%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php if($topProperties->count() > 0): ?>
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
                                <?php $__currentLoopData = $topProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e(\Str::limit($property->title, 40)); ?></td>
                                        <td><?php echo e($property->leads_count); ?></td>
                                        <td>$<?php echo e(number_format($property->total_value ?? 0, 2)); ?></td>
                                        <td>$<?php echo e(number_format(($property->total_value ?? 0) * 0.03, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No properties yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Monthly Performance Chart
        const ctx = document.getElementById('performanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthlyData, 'month')); ?>,
                datasets: [
                    {
                        label: 'Leads',
                        data: <?php echo json_encode(array_column($monthlyData, 'leads')); ?>,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        tension: 0.1,
                        fill: true
                    },
                    {
                        label: 'Closed Deals',
                        data: <?php echo json_encode(array_column($monthlyData, 'closed')); ?>,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.1,
                        fill: true
                    },
                    {
                        label: 'Revenue ($)',
                        data: <?php echo json_encode(array_column($monthlyData, 'revenue')); ?>,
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
                    <?php echo e($pipeline['new']); ?>,
                    <?php echo e($pipeline['contacted']); ?>,
                    <?php echo e($pipeline['viewing']); ?>,
                    <?php echo e($pipeline['negotiation']); ?>,
                    <?php echo e($pipeline['closed']); ?>,
                        <?php echo e($pipeline['lost']); ?>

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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/dashboard/performance.blade.php ENDPATH**/ ?>