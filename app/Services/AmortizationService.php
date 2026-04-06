<?php

namespace App\Services;

class AmortizationService
{
    /**
     * Calculate monthly payment based on annuity (PMT) formula.
     * PMT = P * r * (1 + r)^n / ((1 + r)^n - 1)
     */
    public function calculate(float $principal, float $annualInterestRate, int $months): array
    {
        if ($principal <= 0 || $months <= 0) {
            return [];
        }

        if ($annualInterestRate <= 0) {
            $monthlyPayment = $principal / $months;
            $table = [];
            $balance = $principal;

            for ($m = 1; $m <= $months; $m++) {
                $balance -= $monthlyPayment;
                $table[] = [
                    'month' => $m,
                    'payment' => $monthlyPayment,
                    'principal' => $monthlyPayment,
                    'interest' => 0,
                    'balance' => max(0, $balance),
                ];
            }

            return [
                'monthly_payment' => $monthlyPayment,
                'total_payment' => $principal,
                'total_interest' => 0,
                'table' => $table,
            ];
        }

        $monthlyRate = ($annualInterestRate / 100) / 12;

        $monthlyPayment = $principal *
            ($monthlyRate * pow(1 + $monthlyRate, $months)) /
            (pow(1 + $monthlyRate, $months) - 1);

        $table = [];
        $balance = $principal;
        $totalInterest = 0;

        for ($m = 1; $m <= $months; $m++) {
            $interestPayment = $balance * $monthlyRate;
            $principalPayment = $monthlyPayment - $interestPayment;

            // Adjust last payment rounding
            if ($m === $months) {
                $principalPayment = $balance;
                $monthlyPayment = $principalPayment + $interestPayment;
            }

            $balance -= $principalPayment;
            $totalInterest += $interestPayment;

            $table[] = [
                'month' => $m,
                'payment' => $monthlyPayment,
                'principal' => $principalPayment,
                'interest' => $interestPayment,
                'balance' => max(0, $balance),
            ];
        }

        return [
            'monthly_payment' => $table[0]['payment'],
            'total_payment' => $principal + $totalInterest,
            'total_interest' => $totalInterest,
            'table' => $table,
        ];
    }
}
