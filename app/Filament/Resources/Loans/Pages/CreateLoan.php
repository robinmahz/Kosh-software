<?php

namespace App\Filament\Resources\Loans\Pages;

use App\Filament\Resources\Loans\LoanResource;
use App\Services\LoanService;
use App\Models\Member;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateLoan extends CreateRecord
{
    protected static string $resource = LoanResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        // Set remaining_principal to equal principal for new loans
        $data['remaining_principal'] = $data['principal'];
        // Set accumulated_interest to 0 for new loans
        $data['accumulated_interest'] = 0;

        return $data;
    }
}
