<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MortgageController extends Controller
{
    public function index()
    {
        return view('mortgage.calculator');
    }

    public function calculate(Request $request)
    {
        // Log the request for debugging
        \Log::info('Mortgage calculation requested', $request->all());

        $request->validate([
            'price' => 'required|numeric|min:0',
            'down_payment' => 'required|numeric|min:0',
            'down_payment_type' => 'required|in:amount,percent',
            'interest_rate' => 'required|numeric|min:0|max:30',
            'years' => 'required|integer|min:1|max:40',
            'balloon_years' => 'nullable|integer|min:1|max:40',
            'property_tax_rate' => 'nullable|numeric|min:0|max:10',
            'insurance_rate' => 'nullable|numeric|min:0',
            'hoa_fee' => 'nullable|numeric|min:0',
            'show_amortization' => 'boolean'
        ]);

        // Calculate down payment
        if ($request->down_payment_type == 'percent') {
            $downPaymentAmount = $request->price * ($request->down_payment / 100);
        } else {
            $downPaymentAmount = $request->down_payment;
        }

        $loanAmount = $request->price - $downPaymentAmount;

        // Prevent negative loan amount
        if ($loanAmount < 0) {
            $loanAmount = 0;
        }

        $monthlyRate = ($request->interest_rate / 100) / 12;
        $months      = $request->years * 12;

        // Balloon mortgage: payments are calculated like a longer
        // amortization (e.g. 30 years) but the loan is *due* after the
        // shorter balloon term — the borrower then owes the remaining
        // principal as a single lump sum.  When balloon_years is omitted
        // or equal to years, this collapses back to a normal mortgage.
        $balloonYears  = (int) ($request->balloon_years ?? $request->years);
        $balloonMonths = $balloonYears * 12;
        $isBalloon     = $balloonMonths > 0 && $balloonMonths < $months;

        // Calculate monthly mortgage payment (over the full amortization
        // schedule, not the balloon term)
        if ($request->interest_rate == 0 || $loanAmount <= 0) {
            $monthlyMortgage = $months > 0 ? $loanAmount / $months : 0;
        } else {
            $monthlyMortgage = $loanAmount *
                ($monthlyRate * pow(1 + $monthlyRate, $months)) /
                (pow(1 + $monthlyRate, $months) - 1);
        }

        // For a balloon mortgage, walk the schedule forward to find the
        // outstanding balance at the balloon-payment date.
        $balloonPayment = 0;
        if ($isBalloon) {
            $bal = $loanAmount;
            for ($i = 1; $i <= $balloonMonths; $i++) {
                $interestPart  = $bal * $monthlyRate;
                $principalPart = $monthlyMortgage - $interestPart;
                $bal -= $principalPart;
            }
            $balloonPayment = round(max(0, $bal), 2);
        }

        // Calculate additional costs
        $monthlyPropertyTax = ($request->price * (($request->property_tax_rate ?? 0) / 100)) / 12;
        // Insurance rate is treated as annual dollar amount
        $monthlyInsurance = ($request->insurance_rate ?? 0) / 12;
        $monthlyHOA = $request->hoa_fee ?? 0;

        $totalMonthlyPayment = $monthlyMortgage + $monthlyPropertyTax + $monthlyInsurance + $monthlyHOA;
        $totalPaymentOverLoan = $monthlyMortgage * $months;
        $totalInterest = $totalPaymentOverLoan - $loanAmount;
        $totalCostWithFees = $totalPaymentOverLoan +
            ($monthlyPropertyTax * $months) +
            ($monthlyInsurance * $months) +
            ($monthlyHOA * $months);

        // Generate amortization schedule (only first 60 months for performance)
        $amortization = [];
        $balance = $loanAmount;

        $maxMonths = $request->show_amortization ? min($months, 360) : 0;

        for ($month = 1; $month <= $maxMonths; $month++) {
            $interestPayment = $balance * $monthlyRate;
            $principalPayment = $monthlyMortgage - $interestPayment;
            $balance -= $principalPayment;

            $amortization[] = [
                'month' => $month,
                'payment' => round($monthlyMortgage, 2),
                'principal' => round($principalPayment, 2),
                'interest' => round($interestPayment, 2),
                'balance' => round(max(0, $balance), 2)
            ];
        }

        // Calculate ROI (assuming 6% annual rental yield)
        $annualRentalIncome = $request->price * 0.06;
        $annualMortgageCost = $totalMonthlyPayment * 12;
        $annualCashFlow = $annualRentalIncome - $annualMortgageCost;
        $roi = $downPaymentAmount > 0 ? ($annualCashFlow / $downPaymentAmount) * 100 : 0;

        // Calculate loan-to-value ratio
        $ltv = $request->price > 0 ? ($loanAmount / $request->price) * 100 : 0;

        $response = [
            'success' => true,
            'summary' => [
                'property_price' => $request->price,
                'down_payment' => round($downPaymentAmount, 2),
                'down_payment_percent' => $request->price > 0 ? round(($downPaymentAmount / $request->price) * 100, 2) : 0,
                'loan_amount' => round($loanAmount, 2),
                'loan_term_years' => $request->years,
                'interest_rate' => $request->interest_rate,
                'monthly_mortgage' => round($monthlyMortgage, 2),
                'monthly_tax' => round($monthlyPropertyTax, 2),
                'monthly_insurance' => round($monthlyInsurance, 2),
                'monthly_hoa' => round($monthlyHOA, 2),
                'total_monthly_payment' => round($totalMonthlyPayment, 2),
                'total_payment_30_years' => round($totalPaymentOverLoan, 2),
                'total_interest' => round(max(0, $totalInterest), 2),
                'total_taxes' => round($monthlyPropertyTax * $months, 2),
                'total_insurance' => round($monthlyInsurance * $months, 2),
                'total_hoa' => round($monthlyHOA * $months, 2),
                'total_cost' => round($totalCostWithFees, 2),
                'loan_to_value_ratio' => round($ltv, 1),
                'is_balloon'         => $isBalloon,
                'balloon_years'      => $isBalloon ? $balloonYears : null,
                'balloon_payment'    => $balloonPayment,
                'balloon_due_after_months' => $isBalloon ? $balloonMonths : null,
            ],
            'roi_analysis' => [
                'down_payment' => round($downPaymentAmount, 2),
                'estimated_annual_rent' => round($annualRentalIncome, 2),
                'annual_mortgage_cost' => round($annualMortgageCost, 2),
                'annual_cash_flow' => round($annualCashFlow, 2),
                'cash_on_cash_roi' => round($roi, 2),
                'break_even_year' => $downPaymentAmount > 0 && $annualCashFlow > 0 ? ceil($downPaymentAmount / $annualCashFlow) : 'N/A'
            ],
            'amortization' => $amortization
        ];

        return response()->json($response);
    }
}