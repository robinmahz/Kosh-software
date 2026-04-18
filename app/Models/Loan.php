<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'member_id',
        'principal',
        'rate_per_month',
        'loan_date',
        'remaining_principal',
        'accumulated_interest',
        'status'
    ];

    protected $casts = [
        'loan_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        // Ensure remaining_principal is set to principal on creation if not provided
        static::creating(function ($model) {
            if (is_null($model->remaining_principal)) {
                $model->remaining_principal = $model->principal;
            }
            if (is_null($model->accumulated_interest)) {
                $model->accumulated_interest = 0;
            }
        });
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(Repayment::class);
    }

    public function calculateAccumulatedInterest(): float
    {
        $monthsElapsed = $this->loan_date->diffInMonths(now());
        $totalAccrued = ($this->principal * $this->rate_per_month * $monthsElapsed) / 100;
        
        $totalPaid = $this->repayments()->sum('interest_paid');
        
        return max(0, $totalAccrued - $totalPaid);
    }

    public function updateAccumulatedInterest(): void
    {
        $this->accumulated_interest = $this->calculateAccumulatedInterest();
        $this->save();
    }

    public function getTotalPayable(): float
    {
        return $this->remaining_principal + $this->accumulated_interest;
    }
}
