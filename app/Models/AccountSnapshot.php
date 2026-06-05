<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountSnapshot extends Model
{
    protected $fillable = [
        'financial_account_id',
        'budget_period_id',
        'sync_id',
        'snapshot_on',
        'balance_amount',
        'credit_utilized_amount',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'snapshot_on' => 'date',
            'balance_amount' => 'decimal:2',
            'credit_utilized_amount' => 'decimal:2',
            'synced_at' => 'datetime',
        ];
    }

    public function financialAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class);
    }

    public function budgetPeriod(): BelongsTo
    {
        return $this->belongsTo(BudgetPeriod::class);
    }
}
