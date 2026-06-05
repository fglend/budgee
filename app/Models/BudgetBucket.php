<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetBucket extends Model
{
    protected $fillable = [
        'budget_period_id',
        'allocation_template_item_id',
        'sync_id',
        'name',
        'bucket_type',
        'percentage',
        'budgeted_amount',
        'color',
        'icon',
        'sort_order',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'budgeted_amount' => 'decimal:2',
            'sort_order' => 'integer',
            'synced_at' => 'datetime',
        ];
    }

    public function budgetPeriod(): BelongsTo
    {
        return $this->belongsTo(BudgetPeriod::class);
    }

    public function allocationTemplateItem(): BelongsTo
    {
        return $this->belongsTo(AllocationTemplateItem::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function variances(): HasMany
    {
        return $this->hasMany(BudgetVariance::class);
    }
}
