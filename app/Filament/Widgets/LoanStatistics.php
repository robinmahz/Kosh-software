<?php

namespace App\Filament\Widgets;

use App\Models\Loan;
use App\Models\Repayment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LoanStatistics extends BaseWidget
{
    protected function getStats(): array
    {
        $activeLoans = Loan::where('status', 'active')->get();
        $closedLoans = Loan::where('status', 'closed')->count();

        $totalActivePrincipal = $activeLoans->sum('remaining_principal');
        $totalAccumulatedInterest = $activeLoans->sum(fn ($loan) => $loan->calculateAccumulatedInterest());
        $totalRepaid = Repayment::sum('amount');

        return [
            Stat::make('Total Active Principal', 'Rs. ' . number_format($totalActivePrincipal, 2))
                ->description(count($activeLoans) . ' active loans')
                ->color('danger')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Accumulated Interest', 'Rs. ' . number_format($totalAccumulatedInterest, 2))
                ->description('Total interest due on active loans')
                ->color('warning')
                ->icon('heroicon-o-chart-pie'),

            Stat::make('Total Repaid', 'Rs. ' . number_format($totalRepaid, 2))
                ->description('Amount received from all repayments')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Closed Loans', $closedLoans)
                ->description('Fully repaid loans')
                ->color('info')
                ->icon('heroicon-o-shield-check'),
        ];
    }
}
