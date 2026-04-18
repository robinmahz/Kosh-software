<?php

namespace App\Filament\Widgets;

use App\Models\Loan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ActiveLoans extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int $tableColumnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(Loan::query()->where('status', 'active')->with('member')->latest())
            ->columns([
                Tables\Columns\TextColumn::make('member.name')
                    ->label('Member')
                    ->sortable(),
                Tables\Columns\TextColumn::make('principal')
                    ->money('INR')
                    ->label('Principal')
                    ->sortable(),
                Tables\Columns\TextColumn::make('rate_per_month')
                    ->label('Rate %')
                    ->sortable(),
                Tables\Columns\TextColumn::make('remaining_principal')
                    ->money('INR')
                    ->label('Remaining')
                    ->sortable(),
                Tables\Columns\TextColumn::make('accumulated_interest')
                    ->label('Interest Due')
                    ->formatStateUsing(function ($record) {
                        return 'Rs. ' . number_format($record->calculateAccumulatedInterest(), 2);
                    })
                    ->sortable(),
            ])
            ->defaultPaginationPageOption(10)
            ->paginated([10]);
    }
}
