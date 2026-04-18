<?php

namespace App\Filament\Widgets;

use App\Models\GroupFund;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GroupFundOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $groupFund = GroupFund::getInstance();
        $activeLoanCount = Loan::where('status', 'active')->count();
        $memberCount = Member::where('status', 'active')->count();
        $totalTransactions = Transaction::count();

        return [
            Stat::make('Group Fund Balance', 'Rs. ' . number_format($groupFund->getBalance(), 2))
                ->description('Current available balance')
                ->color('success')
                ->icon('heroicon-o-wallet'),

            Stat::make('Active Loans', $activeLoanCount)
                ->description('Loans currently active')
                ->color('warning')
                ->icon('heroicon-o-document-text'),

            Stat::make('Active Members', $memberCount)
                ->description('Members in good standing')
                ->color('info')
                ->icon('heroicon-o-users'),

            Stat::make('Total Transactions', $totalTransactions)
                ->description('All recorded transactions')
                ->color('primary')
                ->icon('heroicon-o-arrow-path'),
        ];
    }
}
