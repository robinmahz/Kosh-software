<?php

namespace App\Filament\Resources\Repayments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RepaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('loan.id')
                    ->label('Loan'),
                TextEntry::make('amount')
                    ->numeric(),
                TextEntry::make('interest_paid')
                    ->numeric(),
                TextEntry::make('principal_paid')
                    ->numeric(),
                TextEntry::make('repayment_date')
                    ->date(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
