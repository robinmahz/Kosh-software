<?php

namespace App\Filament\Resources\Loans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;

class LoansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('principal')
                    ->label('Principal')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('rate_per_month')
                    ->label('Rate (%)')
                    ->numeric(2)
                    ->sortable(),
                TextColumn::make('loan_date')
                    ->label('Loan Date')
                    ->date('M d, Y')
                    ->sortable(),
                TextColumn::make('remaining_principal')
                    ->label('Remaining')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('accumulated_interest')
                    ->label('Interest Due')
                    ->formatStateUsing(function ($record) {
                        return 'Rs. ' . number_format($record->calculateAccumulatedInterest(), 2);
                    }),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'closed',
                        'warning' => 'active',
                    ]),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('loan_date', 'desc');
    }
}
