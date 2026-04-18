<?php

namespace App\Filament\Resources\Repayments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RepaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('repayment_date')
                    ->label('Repayment Date')
                    ->date('M d, Y')
                    ->sortable(),
                TextColumn::make('loan.member.name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Total Amount')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('interest_paid')
                    ->label('Interest Paid')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('principal_paid')
                    ->label('Principal Paid')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ->defaultSort('repayment_date', 'desc');
    }
}
