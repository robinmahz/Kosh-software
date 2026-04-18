<?php

namespace App\Filament\Resources\Loans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LoanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('member.name')
                    ->label('Member'),
                TextEntry::make('principal')
                    ->numeric(),
                TextEntry::make('rate_per_month')
                    ->numeric(),
                TextEntry::make('loan_date')
                    ->date(),
                TextEntry::make('remaining_principal')
                    ->numeric(),
                TextEntry::make('accumulated_interest')
                    ->label('Interest Due (Current)')
                    ->formatStateUsing(function ($record) {
                        return 'Rs. ' . number_format($record->calculateAccumulatedInterest(), 2);
                    }),
                TextEntry::make('status'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
