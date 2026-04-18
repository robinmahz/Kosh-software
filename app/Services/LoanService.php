<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\Member;
use Carbon\CarbonInterface;
use Exception;

class LoanService
{
    private GroupFundService $groupFundService;
    private TransactionService $transactionService;

    public function __construct(
        GroupFundService $groupFundService,
        TransactionService $transactionService
    ) {
        $this->groupFundService = $groupFundService;
        $this->transactionService = $transactionService;
    }

    public function issueLoan(
        Member $member,
        float $principal,
        float $ratePerMonth,
        ?CarbonInterface $loanDate = null
    ): Loan {
        // Check if group has enough balance
        if (!$this->groupFundService->hasEnoughBalance($principal)) {
            throw new Exception('Insufficient group balance for this loan');
        }

        // Deduct from group fund
        $this->groupFundService->deductFunds($principal);

        // Create loan record
        $loan = Loan::create([
            'member_id' => $member->id,
            'principal' => $principal,
            'rate_per_month' => $ratePerMonth,
            'loan_date' => $loanDate ?? now(),
            'remaining_principal' => $principal,
            'accumulated_interest' => 0,
            'status' => 'active',
        ]);

        // Record transaction
        $this->transactionService->recordTransaction(
            $member,
            'loan_issued',
            $principal,
            "Loan issued with rate {$ratePerMonth}% per month",
            $loanDate ?? now()
        );

        return $loan;
    }

    public function getMemberLoans(Member $member, string $status = null)
    {
        $query = $member->loans();

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    public function getActiveLoansByMember(Member $member)
    {
        return $this->getMemberLoans($member, 'active');
    }

    public function calculateMonthlyInterest(Loan $loan): float
    {
        return ($loan->principal * $loan->rate_per_month) / 100;
    }

    public function updateAccumulatedInterest(Loan $loan): void
    {
        $loan->updateAccumulatedInterest();

        // Record interest transaction
        $interestAmount = $loan->accumulated_interest;
        if ($interestAmount > 0) {
            $this->transactionService->recordTransaction(
                $loan->member,
                'interest_added',
                $interestAmount,
                "Interest accumulated on loan #{$loan->id}",
                now()
            );
        }
    }

    public function updateAllLoansInterest(): void
    {
        $activeLoans = Loan::where('status', 'active')->get();

        foreach ($activeLoans as $loan) {
            $this->updateAccumulatedInterest($loan);
        }
    }

    public function getLoanDetails(Loan $loan): array
    {
        return [
            'loan_id' => $loan->id,
            'member_name' => $loan->member->name,
            'principal' => $loan->principal,
            'rate_per_month' => $loan->rate_per_month,
            'loan_date' => $loan->loan_date,
            'remaining_principal' => $loan->remaining_principal,
            'accumulated_interest' => $loan->accumulated_interest,
            'total_payable' => $loan->getTotalPayable(),
            'status' => $loan->status,
            'days_active' => $loan->loan_date->diffInDays(now()),
        ];
    }

    public function getGroupLoansReport(): array
    {
        $activeLoans = Loan::where('status', 'active')->get();
        $closedLoans = Loan::where('status', 'closed')->get();

        $totalActivePrincipal = $activeLoans->sum('remaining_principal');
        $totalAccumulatedInterest = $activeLoans->sum('accumulated_interest');
        $totalLoansIssued = Loan::sum('principal');
        $totalRepayments = 0;

        foreach ($activeLoans as $loan) {
            foreach ($loan->repayments as $repayment) {
                $totalRepayments += $repayment->amount;
            }
        }

        return [
            'total_active_loans' => $activeLoans->count(),
            'total_closed_loans' => $closedLoans->count(),
            'total_active_principal' => $totalActivePrincipal,
            'total_accumulated_interest' => $totalAccumulatedInterest,
            'total_outstanding_amt' => $totalActivePrincipal + $totalAccumulatedInterest,
            'total_loans_issued' => $totalLoansIssued,
            'total_repayments_received' => $totalRepayments,
        ];
    }
}
