<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\GroupFundOverview;
use App\Filament\Widgets\LoanStatistics;
use App\Filament\Widgets\MemberStatistics;
use App\Filament\Widgets\RecentTransactions;
use App\Filament\Widgets\ActiveLoans;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            GroupFundOverview::class,
            LoanStatistics::class,
            MemberStatistics::class,
            RecentTransactions::class,
            ActiveLoans::class,
        ];
    }
}
