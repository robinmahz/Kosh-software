<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = ['name', 'join_date', 'status'];

    protected $casts = [
        'join_date' => 'date',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getTotalContribution()
    {
        return $this->transactions()
            ->where('type', 'contribution')
            ->sum('amount');
    }

    public function getTotalFines()
    {
        return $this->transactions()
            ->where('type', 'absent_fine')
            ->sum('amount');
    }

    public function getTotalLoansIssued()
    {
        return $this->loans()->sum('principal');
    }

    public function getTotalInterestPaid()
    {
        return $this->transactions()
            ->where('type', 'repayment')
            ->sum('amount') - $this->getActiveLoansPrincipalRepaid();
    }

    public function getOutstandingBalance()
    {
        $totalLoaned = $this->loans()->sum('principal');
        $totalRepaid = $this->transactions()
            ->where('type', 'repayment')
            ->sum('amount');

        return $totalLoaned - $totalRepaid;
    }

    public function getActiveLoansPrincipalRepaid()
    {
        return $this->loans()
            ->where('status', 'active')
            ->sum('remaining_principal');
    }
}
