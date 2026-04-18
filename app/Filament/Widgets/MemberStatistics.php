<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use App\Models\Transaction;
use App\Models\Loan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MemberStatistics extends BaseWidget
{
    protected function getStats(): array
    {
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $inactiveMembers = $totalMembers - $activeMembers;

        $totalContributions = Transaction::where('type', 'contribution')->sum('amount');
        $totalFines = Transaction::where('type', 'absent_fine')->sum('amount');
        $totalLoansIssued = Loan::sum('principal');

        return [
            Stat::make('Total Members', $totalMembers)
                ->description($activeMembers . ' active, ' . $inactiveMembers . ' inactive')
                ->color('primary')
                ->icon('heroicon-o-users'),

            Stat::make('Total Contributions', 'Rs. ' . number_format($totalContributions, 2))
                ->description('Collected from all members')
                ->color('success')
                ->icon('heroicon-o-currency-rupee'),

            Stat::make('Total Fines Collected', 'Rs. ' . number_format($totalFines, 2))
                ->description('From absences across meetings')
                ->color('warning')
                ->icon('heroicon-o-exclamation-triangle'),

            Stat::make('Total Loans Issued', 'Rs. ' . number_format($totalLoansIssued, 2))
                ->description('Principal amount disbursed')
                ->color('info')
                ->icon('heroicon-o-hand-raised'),
        ];
    }
}
