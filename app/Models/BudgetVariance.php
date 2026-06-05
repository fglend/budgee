<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetVariance extends Model
{
    protected $fillable = [
        'budget_period_id',
        'budget_bucket_id',
        'budget_category_id',
        'sync_id',
        'projected_amount',
        'actual_amount',
        'difference_amount',
        'status',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'projected_amount' => 'decimal:2',
            'actual_amount' => 'decimal:2',
            'difference_amount' => 'decimal:2',
            'synced_at' => 'datetime',
        ];
    }

    public function budgetPeriod(): BelongsTo
    {
        return $this->belongsTo(BudgetPeriod::class);
    }

    public function budgetBucket(): BelongsTo
    {
        return $this->belongsTo(BudgetBucket::class);
    }

    public function budgetCategory(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class);
    }
}
