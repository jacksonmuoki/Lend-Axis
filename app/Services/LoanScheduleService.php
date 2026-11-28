<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

class LoanScheduleService
{
    /**
     * Number of periods in one year for each interest-rate basis.
     */
    private const PERIODS_PER_YEAR = [
        'daily' => 365,
        'weekly' => 52,
        'monthly' => 12,
        'annual' => 1,
    ];

    /**
     * Generate a complete loan repayment schedule.
     *
     * Required data:
     * principal_amount
     * interest_rate
     * interest_method: flat | reducing_balance
     * interest_rate_basis: daily | weekly | monthly | annual
     * repayment_frequency: daily | weekly | monthly
     * repayment_term
     * first_payment_date
     */
    public function generate(array $data): array
    {
        $principal = round((float) ($data['principal_amount'] ?? 0), 2);
        $interestRate = (float) ($data['interest_rate'] ?? 0);

        $method = strtolower(trim((string) ($data['interest_method'] ?? 'flat')));
        $rateBasis = strtolower(trim((string) ($data['interest_rate_basis'] ?? 'monthly')));
        $frequency = strtolower(trim((string) ($data['repayment_frequency'] ?? 'monthly')));

        $term = filter_var(
            $data['repayment_term'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($principal <= 0) {
            throw new InvalidArgumentException('The principal amount must be greater than zero.');
        }

        if (! is_finite($interestRate) || $interestRate < 0) {
            throw new InvalidArgumentException('The interest rate must be a valid non-negative number.');
        }

        if ($term === false || $term === null || $term < 1) {
            throw new InvalidArgumentException('The repayment term must be at least one instalment.');
        }

        if (! in_array($method, ['flat', 'reducing_balance'], true)) {
            throw new InvalidArgumentException('Interest method must be flat or reducing_balance.');
        }

        if (! array_key_exists($rateBasis, self::PERIODS_PER_YEAR)) {
            throw new InvalidArgumentException('Invalid interest rate basis.');
        }

        if (! in_array($frequency, ['daily', 'weekly', 'monthly'], true)) {
            throw new InvalidArgumentException('Invalid repayment frequency.');
        }

        if (empty($data['first_payment_date'])) {
            throw new InvalidArgumentException('The first payment date is required.');
        }

        try {
            $firstPaymentDate = CarbonImmutable::parse(
                $data['first_payment_date']
            )->startOfDay();
        } catch (\Throwable $exception) {
            throw new InvalidArgumentException('The first payment date is invalid.');
        }

        // Convert the configured interest rate into an annual nominal rate.
        $annualRate = (
            $interestRate / 100
        ) * self::PERIODS_PER_YEAR[$rateBasis];

        // Convert annual rate into the rate for one repayment period.
        $periodicRate = $annualRate / self::PERIODS_PER_YEAR[$frequency];

        if (! is_finite($periodicRate)) {
            throw new InvalidArgumentException('Unable to calculate the periodic interest rate.');
        }

        $schedule = match ($method) {
            'flat' => $this->generateFlatSchedule(
                $principal,
                $periodicRate,
                $term,
                $firstPaymentDate,
                $frequency
            ),

            'reducing_balance' => $this->generateReducingSchedule(
                $principal,
                $periodicRate,
                $term,
                $firstPaymentDate,
                $frequency
            ),
        };

        $totalPrincipal = round(
            array_sum(array_column($schedule, 'principal_due')),
            2
        );

        $totalInterest = round(
            array_sum(array_column($schedule, 'interest_due')),
            2
        );

        $totalRepayable = round(
            array_sum(array_column($schedule, 'total_due')),
            2
        );

        // Protect against rounding differences.
        if (abs($totalPrincipal - $principal) > 0.01) {
            throw new InvalidArgumentException(
                'The generated schedule does not reconcile with the principal amount.'
            );
        }

        if (abs($totalRepayable - ($principal + $totalInterest)) > 0.01) {
            throw new InvalidArgumentException(
                'The generated schedule contains a rounding discrepancy.'
            );
        }

        return [
            'principal_amount' => $principal,
            'interest_rate' => $interestRate,
            'interest_method' => $method,
            'interest_rate_basis' => $rateBasis,
            'repayment_frequency' => $frequency,
            'repayment_term' => $term,
            'annual_interest_rate' => round($annualRate, 8),
            'periodic_interest_rate' => round($periodicRate, 10),

            'total_principal' => $totalPrincipal,
            'total_interest' => $totalInterest,
            'total_repayable' => $totalRepayable,

            'installment_amount' => $schedule[0]['total_due'],
            'first_payment_date' => $schedule[0]['due_date'],
            'maturity_date' => $schedule[count($schedule) - 1]['due_date'],

            'schedule' => $schedule,
        ];
    }

    /**
     * Generate a flat-interest repayment schedule.
     */
    private function generateFlatSchedule(
        float $principal,
        float $periodicRate,
        int $term,
        CarbonImmutable $firstPaymentDate,
        string $frequency
    ): array {
        $totalInterest = round(
            $principal * $periodicRate * $term,
            2
        );

        $regularPrincipal = round($principal / $term, 2);
        $regularInterest = round($totalInterest / $term, 2);

        $remainingPrincipal = $principal;
        $schedule = [];
        $interestAllocated = 0;

        for ($number = 1; $number <= $term; $number++) {
            $principalDue = $number === $term
                ? $remainingPrincipal
                : min($regularPrincipal, $remainingPrincipal);

            $interestDue = $number === $term
                ? round($totalInterest - $interestAllocated, 2)
                : $regularInterest;

            $principalDue = round($principalDue, 2);
            $interestDue = round($interestDue, 2);

            $remainingPrincipal = round(
                max(0, $remainingPrincipal - $principalDue),
                2
            );

            $interestAllocated = round(
                $interestAllocated + $interestDue,
                2
            );

            $schedule[] = $this->buildScheduleRow(
                $number,
                $this->calculateDueDate(
                    $firstPaymentDate,
                    $frequency,
                    $number - 1
                ),
                $principalDue,
                $interestDue,
                $remainingPrincipal
            );
        }

        return $schedule;
    }

    /**
     * Generate a reducing-balance repayment schedule.
     *
     * Uses the standard amortisation formula.
     */
    private function generateReducingSchedule(
        float $principal,
        float $periodicRate,
        int $term,
        CarbonImmutable $firstPaymentDate,
        string $frequency
    ): array {
        if ($periodicRate == 0.0) {
            $regularPayment = $principal / $term;
        } else {
            $factor = pow(1 + $periodicRate, $term);

            if (! is_finite($factor) || $factor <= 1) {
                throw new InvalidArgumentException(
                    'Unable to calculate the reducing-balance instalment.'
                );
            }

            $regularPayment = (
                $principal * $periodicRate * $factor
            ) / ($factor - 1);
        }

        $regularPayment = round($regularPayment, 2);

        $remainingPrincipal = $principal;
        $schedule = [];

        for ($number = 1; $number <= $term; $number++) {
            $interestDue = round(
                $remainingPrincipal * $periodicRate,
                2
            );

            // The final instalment clears the remaining principal.
            if ($number === $term) {
                $principalDue = $remainingPrincipal;
            } else {
                $principalDue = round(
                    $regularPayment - $interestDue,
                    2
                );

                if ($principalDue <= 0) {
                    throw new InvalidArgumentException(
                        'The repayment term is too short to repay the principal at this interest rate.'
                    );
                }

                $principalDue = min(
                    $principalDue,
                    $remainingPrincipal
                );
            }

            $principalDue = round($principalDue, 2);

            $remainingPrincipal = round(
                max(0, $remainingPrincipal - $principalDue),
                2
            );

            $schedule[] = $this->buildScheduleRow(
                $number,
                $this->calculateDueDate(
                    $firstPaymentDate,
                    $frequency,
                    $number - 1
                ),
                $principalDue,
                $interestDue,
                $remainingPrincipal
            );
        }

        return $schedule;
    }

    /**
     * Build a repayment schedule row.
     */
    private function buildScheduleRow(
        int $number,
        CarbonImmutable $dueDate,
        float $principalDue,
        float $interestDue,
        float $balanceAfter
    ): array {
        $principalDue = round($principalDue, 2);
        $interestDue = round($interestDue, 2);

        return [
            'installment_number' => $number,
            'due_date' => $dueDate->toDateString(),

            'principal_due' => $principalDue,
            'interest_due' => $interestDue,
            'total_due' => round($principalDue + $interestDue, 2),

            'principal_paid' => 0.00,
            'interest_paid' => 0.00,
            'total_paid' => 0.00,

            'balance_after' => round($balanceAfter, 2),
            'status' => 'pending',
            'paid_at' => null,
        ];
    }

    /**
     * Calculate instalment due dates.
     *
     * The supplied date is instalment number one.
     */
    private function calculateDueDate(
        CarbonImmutable $firstPaymentDate,
        string $frequency,
        int $period
    ): CarbonImmutable {
        return match ($frequency) {
            'daily' => $firstPaymentDate->addDays($period),

            'weekly' => $firstPaymentDate->addWeeks($period),

            'monthly' => $firstPaymentDate->addMonthsNoOverflow($period),

            default => throw new InvalidArgumentException(
                'Unsupported repayment frequency.'
            ),
        };
    }
}
