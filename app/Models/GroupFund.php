<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupFund extends Model
{
    protected $table = 'group_fund';
    protected $fillable = ['balance'];

    public static function getInstance()
    {
        return self::firstOrCreate([], ['balance' => 0]);
    }

    public function addAmount(float $amount): void
    {
        $this->balance += $amount;
        $this->save();
    }

    public function deductAmount(float $amount): bool
    {
        if ($this->balance < $amount) {
            return false;
        }
        $this->balance -= $amount;
        $this->save();
        return true;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}
