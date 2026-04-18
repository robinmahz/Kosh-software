<?php

namespace App\Filament\Resources\Repayments\Pages;

use App\Filament\Resources\Repayments\RepaymentResource;
use Filament\Resources\Pages\CreateRecord;

use App\Models\Loan;
use App\Services\RepaymentService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CreateRepayment extends CreateRecord
{
    protected static string $resource = RepaymentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $loan = Loan::findOrFail($data['loan_id']);
        $service = app(RepaymentService::class);

        return $service->processRepayment(
            $loan,
            (float) $data['amount'],
            $data['repayment_date'] ? Carbon::parse($data['repayment_date']) : now()
        );
    }
}
