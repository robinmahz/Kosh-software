<?php

namespace App\Services;

use App\Models\GroupFund;

class GroupFundService
{
    public function getBalance(): float
    {
        return GroupFund::getInstance()->getBalance();
    }

    public function addFunds(float $amount): void
    {
        GroupFund::getInstance()->addAmount($amount);
    }

    public function deductFunds(float $amount): bool
    {
        return GroupFund::getInstance()->deductAmount($amount);
    }

    public function hasEnoughBalance(float $amount): bool
    {
        return $this->getBalance() >= $amount;
    }

    public function getBalanceSummary(): array
    {
        $fund = GroupFund::getInstance();

        return [
            'current_balance' => $fund->getBalance(),
            'formatted_balance' => 'Rs. ' . number_format($fund->getBalance(), 2),
            'last_updated' => $fund->updated_at,
        ];
    }
}
