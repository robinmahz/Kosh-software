<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\Repayment;
use Carbon\CarbonInterface;
use Exception;

class RepaymentService
{
    private GroupFundService $groupFundService;
    private TransactionService $transactionService;
    private LoanService $loanService;

    public function __construct(
        GroupFundService $groupFundService,
        TransactionService $transactionService,
        LoanService $loanService
    ) {
        $this->groupFundService = $groupFundService;
        $this->transactionService = $transactionService;
        $this->loanService = $loanService;
    }

    public function processRepayment(
        Loan $loan,
        float $amount,
        ?CarbonInterface $repaymentDate = null
    ): Repayment {
        if ($loan->status !== 'active') {
            throw new Exception('Loan is not active');
        }

        if ($amount <= 0) {
            throw new Exception('Repayment amount must be greater than 0');
        }

        // Recalculate interest before processing repayment
        $this->loanService->updateAccumulatedInterest($loan);
        $loan->refresh();

        $repaymentDate = $repaymentDate ?? now();
        $interestPaid = 0;
        $principalPaid = 0;

        // Priority 1: Clear interest first
        if ($loan->accumulated_interest > 0) {
            $interestPaid = min($amount, $loan->accumulated_interest);
            $loan->accumulated_interest -= $interestPaid;
            $amount -= $interestPaid;
        }

        // Priority 2: Clear principal with remaining amount
        if ($amount > 0 && $loan->remaining_principal > 0) {
            $principalPaid = min($amount, $loan->remaining_principal);
            $loan->remaining_principal -= $principalPaid;
        }

        // If principal is fully paid, close the loan
        if ($loan->remaining_principal <= 0) {
            $loan->status = 'closed';
            $loan->remaining_principal = 0;
        }

        $loan->save();

        // Add funds to group balance
        $this->groupFundService->addFunds($interestPaid + $principalPaid);

        // Create repayment record
        $repayment = Repayment::create([
            'loan_id' => $loan->id,
            'amount' => $interestPaid + $principalPaid,
            'interest_paid' => $interestPaid,
            'principal_paid' => $principalPaid,
            'repayment_date' => $repaymentDate,
        ]);

        // Record transaction
        $this->transactionService->recordTransaction(
            $loan->member,
            'repayment',
            $interestPaid + $principalPaid,
            "Repayment: Interest Rs.{$interestPaid}, Principal Rs.{$principalPaid}",
            $repaymentDate
        );

        return $repayment;
    }

    public function getLoanRepaymentHistory(Loan $loan)
    {
        return $loan->repayments()->orderBy('repayment_date')->get();
    }

    public function getMemberRepaymentHistory(int $memberId)
    {
        return Repayment::whereHas('loan', function ($query) {
            $query->where('member_id', \request('memberId', 0));
        })->orderByDesc('repayment_date')->get();
    }

    public function getRepaymentStatus(Loan $loan): array
    {
        $totalRepaid = $loan->repayments()->sum('amount');
        $totalPayable = $loan->getTotalPayable();
        $remainingPayable = $totalPayable - $totalRepaid;

        return [
            'principal_original' => $loan->principal,
            'principal_remaining' => $loan->remaining_principal,
            'interest_accumulated' => $loan->accumulated_interest,
            'total_payable' => $totalPayable,
            'total_repaid' => $totalRepaid,
            'remaining_payable' => max(0, $remainingPayable),
            'repayment_percentage' => $totalPayable > 0 ? ($totalRepaid / $totalPayable) * 100 : 0,
            'status' => $loan->status,
        ];
    }

    public function getGroupRepaymentStats(): array
    {
        $allRepayments = Repayment::all();
        $totalRepaid = $allRepayments->sum('amount');
        $totalInterestrepaid = $allRepayments->sum('interest_paid');
        $totalPrincipalRepaid = $allRepayments->sum('principal_paid');

        return [
            'total_repayments' => $allRepayments->count(),
            'total_amount_repaid' => $totalRepaid,
            'total_interest_repaid' => $totalInterestrepaid,
            'total_principal_repaid' => $totalPrincipalRepaid,
            'average_repayment_amount' => $allRepayments->count() > 0 ? $totalRepaid / $allRepayments->count() : 0,
        ];
    }
}
