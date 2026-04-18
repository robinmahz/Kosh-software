<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Member;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class TransactionService
{
    public function recordTransaction(
        ?Member $member,
        string $type,
        float $amount,
        ?string $description = null,
        ?CarbonInterface $date = null
    ): Transaction {
        return Transaction::create([
            'member_id' => $member?->id,
            'type' => $type,
            'amount' => $amount,
            'description' => $description,
            'transaction_date' => $date ?? now(),
        ]);
    }

    public function getTransactionsByType(string $type, ?CarbonInterface $from = null, ?CarbonInterface $to = null)
    {
        $query = Transaction::where('type', $type);

        if ($from) {
            $query->where('transaction_date', '>=', $from);
        }

        if ($to) {
            $query->where('transaction_date', '<=', $to);
        }

        return $query->get();
    }

    public function getMemberTransactions(Member $member, ?string $type = null, int $limit = 50)
    {
        $query = $member->transactions();

        if ($type) {
            $query->where('type', $type);
        }

        return $query->latest('transaction_date')->take($limit)->get();
    }

    public function getTotalByType(string $type): float
    {
        return Transaction::where('type', $type)->sum('amount');
    }

    public function getMonthlyReport(int $year, int $month)
    {
        $from = Carbon::createFromDate($year, $month, 1);
        $to = $from->clone()->endOfMonth();

        return [
            'contributions' => $this->getTransactionsByType('contribution', $from, $to)->sum('amount'),
            'fines' => $this->getTransactionsByType('absent_fine', $from, $to)->sum('amount'),
            'loans_issued' => $this->getTransactionsByType('loan_issued', $from, $to)->sum('amount'),
            'repayments' => $this->getTransactionsByType('repayment', $from, $to)->sum('amount'),
            'interest' => $this->getTransactionsByType('interest_added', $from, $to)->sum('amount'),
        ];
    }

    public function getTransactionHistory(int $limit = 100)
    {
        return Transaction::latest('transaction_date')->take($limit)->get();
    }
}
