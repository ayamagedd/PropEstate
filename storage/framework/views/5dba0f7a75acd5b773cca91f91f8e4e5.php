

<?php $__env->startSection('title', 'Mortgage Calculator'); ?>

<?php $__env->startSection('styles'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .amortization-table {
            max-height: 500px;
            overflow-y: auto;
        }

        .amortization-table thead th {
            position: sticky;
            top: 0;
            background: #343a40;
            color: white;
            z-index: 10;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12 text-center mb-4">
                <h1>Mortgage Calculator</h1>
                <p class="text-muted">Calculate your monthly payments, total interest, and investment returns</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-home"></i> Loan Details</h4>
                    </div>
                    <div class="card-body">
                        <form id="mortgageForm">
                            <div class="mb-3">
                                <label class="form-label">Property Price ($)</label>
                                <input type="number" class="form-control" id="price" name="price" value="300000" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Down Payment</label>
                                <div class="row">
                                    <div class="col-8">
                                        <input type="number" class="form-control" id="down_payment" name="down_payment"
                                            value="20">
                                    </div>
                                    <div class="col-4">
                                        <select class="form-select" id="down_payment_type" name="down_payment_type">
                                            <option value="percent" selected>Percent (%)</option>
                                            <option value="amount">Amount ($)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Interest Rate (%)</label>
                                <input type="number" step="0.1" class="form-control" id="interest_rate" name="interest_rate"
                                    value="5.0" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Loan Term (Years)</label>
                                <select class="form-select" id="years" name="years">
                                    <option value="15">15 years</option>
                                    <option value="20">20 years</option>
                                    <option value="30" selected>30 years</option>
                                </select>
                                <small class="text-muted">Used to compute the monthly payment.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Balloon Term (Years)
                                    <span class="badge bg-secondary">optional</span>
                                </label>
                                <select class="form-select" id="balloon_years" name="balloon_years">
                                    <option value="">— no balloon —</option>
                                    <option value="3">3 years</option>
                                    <option value="5">5 years</option>
                                    <option value="7">7 years</option>
                                    <option value="10">10 years</option>
                                    <option value="15">15 years</option>
                                </select>
                                <small class="text-muted">
                                    If set, monthly payments use the full amortization schedule but the
                                    remaining balance is due as a single lump sum after this many years.
                                </small>
                            </div>

                            <hr>
                            <h5><i class="fas fa-plus-circle"></i> Additional Costs (Optional)</h5>

                            <div class="mb-3">
                                <label class="form-label">Annual Property Tax (%)</label>
                                <input type="number" step="0.1" class="form-control" id="property_tax_rate"
                                    name="property_tax_rate" value="1.2">
                                <small class="text-muted">Typical rate: 1.1% of property value</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Annual Home Insurance ($)</label>
                                <input type="number" class="form-control" id="insurance_rate" name="insurance_rate"
                                    value="1200">
                                <small class="text-muted">Enter the annual insurance premium amount</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Monthly HOA Fee ($)</label>
                                <input type="number" class="form-control" id="hoa_fee" name="hoa_fee" value="0">
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="show_amortization"
                                    name="show_amortization">
                                <label class="form-check-label" for="show_amortization">
                                    Show full amortization schedule
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-calculator"></i> Calculate Mortgage
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div id="results" style="display: none;">
                    <div class="card shadow mb-4">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0"><i class="fas fa-chart-line"></i> Monthly Payment</h4>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-6">
                                    <h6>Principal & Interest</h6>
                                    <h2 class="text-success" id="monthlyPayment">$0</h2>
                                </div>
                                <div class="col-md-6">
                                    <h6>Total Monthly Cost</h6>
                                    <h2 class="text-primary" id="totalMonthlyPayment">$0</h2>
                                    <small>Including Tax, Insurance & HOA</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header bg-info text-white">
                            <h4 class="mb-0"><i class="fas fa-info-circle"></i> Loan Summary</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Property Price:</strong> <span id="displayPropertyPrice"></span></p>
                                    <p><strong>Down Payment:</strong> <span id="displayDownPayment"></span></p>
                                    <p><strong>Loan Amount:</strong> <span id="displayLoanAmount"></span></p>
                                    <p><strong>Loan-to-Value Ratio:</strong> <span id="displayLTV"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Total Interest:</strong> <span id="displayTotalInterest"
                                            class="text-danger"></span></p>
                                    <p><strong>Total Cost:</strong> <span id="displayTotalCost"></span></p>
                                    <p><strong>Total Taxes Paid:</strong> <span id="displayTotalTaxes"></span></p>
                                    <p><strong>Total Insurance Paid:</strong> <span id="displayTotalInsurance"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h4 class="mb-0"><i class="fas fa-chart-bar"></i> ROI Analysis</h4>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <h6>Cash-on-Cash ROI</h6>
                                    <h3 class="text-success" id="displayROI">0%</h3>
                                </div>
                                <div class="col-md-4">
                                    <h6>Annual Cash Flow</h6>
                                    <h4 id="displayAnnualCashFlow">$0</h4>
                                </div>
                                <div class="col-md-4">
                                    <h6>Break-Even Year</h6>
                                    <h4 id="displayBreakEvenYear">N/A</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="loading" style="display: none;" class="text-center mt-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Calculating your mortgage...</p>
                </div>

                <div id="initialMessage" class="text-center mt-4 text-muted">
                    <i class="fas fa-hand-point-left fa-3x"></i>
                    <p class="mt-2">Enter loan details and click "Calculate Mortgage" to see results</p>
                </div>
            </div>
        </div>

        <div id="amortizationSection" style="display: none;" class="mt-4">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Full Amortization Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <button onclick="printAmortization()" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Print
                        </button>
                        <button onclick="exportToCSV()" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Export CSV
                        </button>
                    </div>
                    <div class="amortization-table">
                        <table class="table table-sm table-striped" id="amortizationTable">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Payment</th>
                                    <th>Principal</th>
                                    <th>Interest</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody id="amortizationBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('mortgageForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            document.getElementById('results').style.display = 'none';
            document.getElementById('amortizationSection').style.display = 'none';
            document.getElementById('initialMessage').style.display = 'none';
            document.getElementById('loading').style.display = 'block';

            let price = parseFloat(document.getElementById('price').value);
            let downPayment = parseFloat(document.getElementById('down_payment').value);
            let downPaymentType = document.getElementById('down_payment_type').value;
            let interestRate = parseFloat(document.getElementById('interest_rate').value);
            let years = parseInt(document.getElementById('years').value);
            let balloonYearsRaw = document.getElementById('balloon_years').value;
            let balloonYears = balloonYearsRaw ? parseInt(balloonYearsRaw) : null;
            let propertyTaxRate = parseFloat(document.getElementById('property_tax_rate').value || 0);
            let insuranceRate = parseFloat(document.getElementById('insurance_rate').value || 0);
            let hoaFee = parseFloat(document.getElementById('hoa_fee').value || 0);
            let showAmortization = document.getElementById('show_amortization').checked ? 1 : 0;

            const data = {
                price: price,
                down_payment: downPayment,
                down_payment_type: downPaymentType,
                interest_rate: interestRate,
                years: years,
                balloon_years: balloonYears,
                property_tax_rate: propertyTaxRate,
                insurance_rate: insuranceRate,
                hoa_fee: hoaFee,
                show_amortization: showAmortization
            };

            try {
                const response = await fetch('/mortgage/calculate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    displayResults(result);
                    document.getElementById('results').style.display = 'block';
                    if (result.amortization && result.amortization.length > 0 && showAmortization) {
                        displayAmortization(result.amortization);
                        document.getElementById('amortizationSection').style.display = 'block';
                    }
                } else {
                    alert('Error: ' + (result.message || 'Could not calculate'));
                    document.getElementById('initialMessage').style.display = 'block';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                document.getElementById('initialMessage').style.display = 'block';
            } finally {
                document.getElementById('loading').style.display = 'none';
            }
        });

        function displayResults(result) {
            const summary = result.summary;
            const roi = result.roi_analysis;

            document.getElementById('monthlyPayment').innerHTML = `$${summary.monthly_mortgage.toLocaleString()}`;
            document.getElementById('totalMonthlyPayment').innerHTML = `$${summary.total_monthly_payment.toLocaleString()}`;
            document.getElementById('displayPropertyPrice').innerHTML = `$${summary.property_price.toLocaleString()}`;
            document.getElementById('displayDownPayment').innerHTML = `$${summary.down_payment.toLocaleString()} (${summary.down_payment_percent}%)`;
            document.getElementById('displayLoanAmount').innerHTML = `$${summary.loan_amount.toLocaleString()}`;
            document.getElementById('displayLTV').innerHTML = `${summary.loan_to_value_ratio}%`;
            document.getElementById('displayTotalInterest').innerHTML = `$${summary.total_interest.toLocaleString()}`;
            document.getElementById('displayTotalCost').innerHTML = `$${summary.total_cost.toLocaleString()}`;
            document.getElementById('displayTotalTaxes').innerHTML = `$${summary.total_taxes.toLocaleString()}`;
            document.getElementById('displayTotalInsurance').innerHTML = `$${summary.total_insurance.toLocaleString()}`;
            document.getElementById('displayROI').innerHTML = `${roi.cash_on_cash_roi}%`;
            document.getElementById('displayAnnualCashFlow').innerHTML = `$${roi.annual_cash_flow.toLocaleString()}`;
            document.getElementById('displayBreakEvenYear').innerHTML = roi.break_even_year;

            // Balloon payment alert (if a balloon term was set)
            let balloonBox = document.getElementById('balloonBox');
            if (!balloonBox) {
                balloonBox = document.createElement('div');
                balloonBox.id = 'balloonBox';
                balloonBox.className = 'alert alert-warning mt-3';
                document.getElementById('results').appendChild(balloonBox);
            }
            if (summary.is_balloon) {
                balloonBox.style.display = 'block';
                balloonBox.innerHTML =
                    '<strong><i class="fas fa-exclamation-triangle"></i> Balloon payment due:</strong> ' +
                    '$' + Number(summary.balloon_payment).toLocaleString() +
                    ' after ' + summary.balloon_years + ' years (' +
                    summary.balloon_due_after_months + ' months).';
            } else {
                balloonBox.style.display = 'none';
            }
        }

        function displayAmortization(amortization) {
            const tbody = document.getElementById('amortizationBody');
            tbody.innerHTML = '';

            amortization.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.month}</td>
                    <td>$${item.payment.toLocaleString()}</td>
                    <td>$${item.principal.toLocaleString()}</td>
                    <td>$${item.interest.toLocaleString()}</td>
                    <td>$${item.balance.toLocaleString()}</td>
                `;
                tbody.appendChild(row);
            });
        }

        function printAmortization() {
            const printContent = document.getElementById('amortizationSection').innerHTML;
            const originalContent = document.body.innerHTML;
            document.body.innerHTML = '<div class="container">' + printContent + '</div>';
            window.print();
            document.body.innerHTML = originalContent;
            location.reload();
        }

        function exportToCSV() {
            const rows = [['Month', 'Payment', 'Principal', 'Interest', 'Balance']];
            document.querySelectorAll('#amortizationBody tr').forEach(tr => {
                const row = [];
                tr.querySelectorAll('td').forEach(td => row.push(td.innerText));
                rows.push(row);
            });
            const csv = rows.map(row => row.join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'amortization_schedule.csv';
            a.click();
            URL.revokeObjectURL(url);
        }

        document.getElementById('down_payment_type').addEventListener('change', function () {
            const input = document.getElementById('down_payment');
            if (this.value === 'percent') {
                input.placeholder = 'Percentage (%)';
                if (input.value > 100) input.value = '20';
            } else {
                input.placeholder = 'Amount ($)';
                const price = document.getElementById('price').value;
                input.value = price ? (price * 0.2).toFixed(0) : '60000';
            }
        });

        document.getElementById('price').addEventListener('change', function () {
            const downPaymentType = document.getElementById('down_payment_type').value;
            if (downPaymentType === 'amount') {
                const price = parseFloat(this.value || 0);
                document.getElementById('down_payment').value = (price * 0.2).toFixed(0);
            }
        });

        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('mortgageForm').dispatchEvent(new Event('submit'));
            }, 500);
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/mortgage/calculator.blade.php ENDPATH**/ ?>