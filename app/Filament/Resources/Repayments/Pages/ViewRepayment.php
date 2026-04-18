<?php

namespace App\Filament\Resources\Repayments\Pages;

use App\Filament\Resources\Repayments\RepaymentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRepayment extends ViewRecord
{
    protected static string $resource = RepaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
