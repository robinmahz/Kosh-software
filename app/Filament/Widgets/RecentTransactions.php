<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentTransactions extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int $tableColumnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(Transaction::query()->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('transaction_date')
                    ->date('M d, Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('member.name')
                    ->label('Member')
                    ->limit(20),
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'primary' => 'contribution',
                        'warning' => 'absent_fine',
                        'danger' => 'loan_issued',
                        'info' => 'interest_added',
                        'success' => 'repayment',
                    ]),
                Tables\Columns\TextColumn::make('amount')
                    ->money('INR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->limit(30),
            ])
            ->defaultPaginationPageOption(10)
            ->paginated([10]);
    }
}
