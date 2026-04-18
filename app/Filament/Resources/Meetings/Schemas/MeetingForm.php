<?php

namespace App\Filament\Resources\Meetings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Schemas\Schema;

class MeetingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('meeting_date')
                    ->label('Meeting Date')
                    ->required(),
                Section::make('Collection Details')
                    ->description('Updated after processing contributions')
                    ->schema([
                        TextInput::make('total_contributions')
                            ->label('Total Contributions (Rs.)')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->disabled(),
                        TextInput::make('total_fines')
                            ->label('Total Fines (Rs.)')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->disabled(),
                    ]),
            ]);
    }
}
