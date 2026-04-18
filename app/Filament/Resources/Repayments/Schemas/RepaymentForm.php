<?php

namespace App\Filament\Resources\Repayments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Loan;
use Filament\Schemas\Components\Section;

class RepaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Repayment Details')
                    ->schema([
                        Select::make('loan_id')
                            ->label('Loan')
                            ->relationship('loan', 'id')
                            ->getOptionLabelFromRecordUsing(fn(Loan $record) => "{$record->member->name} - Principal: Rs. " . number_format($record->principal, 2))
                            ->required()
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(fn ($set, $get) => self::updateSplit($set, $get)),
                        TextInput::make('amount')
                            ->label('Repayment Amount (Rs.)')
                            ->required()
                            ->numeric()
                            ->step(0.01)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, $get) => self::updateSplit($set, $get)),
                        DatePicker::make('repayment_date')
                            ->label('Repayment Date')
                            ->default(now())
                            ->required(),
                    ]),
                Section::make('Auto-Calculated')
                    ->description('Interest is cleared first, then principal')
                    ->schema([
                        TextInput::make('interest_paid')
                            ->label('Interest Paid (Rs.)')
                            ->numeric()
                            ->default(0)
                            ->dehydrated()
                            ->readOnly(),
                        TextInput::make('principal_paid')
                            ->label('Principal Paid (Rs.)')
                            ->numeric()
                            ->default(0)
                            ->dehydrated()
                            ->readOnly(),
                    ]),
            ]);
    }

    public static function updateSplit(callable $set, callable $get): void
    {
        $loanId = $get('loan_id');
        $amount = (float) $get('amount');

        if (!$loanId || $amount <= 0) {
            $set('interest_paid', 0);
            $set('principal_paid', 0);
            return;
        }

        $loan = Loan::find($loanId);
        if (!$loan) return;

        // Use the same logic as the service for preview
        $accInterest = $loan->calculateAccumulatedInterest();
        $interestPaid = min($amount, $accInterest);
        $remainingAmount = $amount - $interestPaid;
        $principalPaid = min($remainingAmount, $loan->remaining_principal);

        $set('interest_paid', number_format($interestPaid, 2, '.', ''));
        $set('principal_paid', number_format($principalPaid, 2, '.', ''));
    }
}
