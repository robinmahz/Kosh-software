<?php

namespace App\Filament\Resources\Loans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Member;
use Filament\Schemas\Components\Section;

class LoanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Loan Details')
                    ->schema([
                        Select::make('member_id')
                            ->label('Member')
                            ->relationship('member', 'name')
                            ->options(Member::pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                        TextInput::make('principal')
                            ->label('Principal Amount (Rs.)')
                            ->required()
                            ->numeric()
                            ->step(0.01),
                        TextInput::make('rate_per_month')
                            ->label('Monthly Interest Rate (%)')
                            ->required()
                            ->numeric()
                            ->step(0.01),
                        DatePicker::make('loan_date')
                            ->label('Loan Date')
                            ->required(),
                    ]),
                Section::make('System Managed')
                    ->description('These fields are automatically set')
                    ->schema([
                        TextInput::make('remaining_principal')
                            ->label('Remaining Principal (Rs.)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->default(0),
                        TextInput::make('accumulated_interest')
                            ->label('Accumulated Interest (Rs.)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->default(0),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'closed' => 'Closed',
                            ])
                            ->dehydrated()
                            ->default('active'),
                    ]),
            ]);
    }
}
