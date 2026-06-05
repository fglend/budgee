<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AllocationTemplateItem extends Model
{
    protected $fillable = [
        'allocation_template_id',
        'sync_id',
        'name',
        'bucket_type',
        'percentage',
        'color',
        'icon',
        'sort_order',
        'is_rollover_enabled',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'sort_order' => 'integer',
            'is_rollover_enabled' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    public function allocationTemplate(): BelongsTo
    {
        return $this->belongsTo(AllocationTemplate::class);
    }

    public function budgetBuckets(): HasMany
    {
        return $this->hasMany(BudgetBucket::class);
    }

    public function sourceRolloverRules(): HasMany
    {
        return $this->hasMany(RolloverRule::class, 'source_template_item_id');
    }

    public function targetRolloverRules(): HasMany
    {
        return $this->hasMany(RolloverRule::class, 'target_template_item_id');
    }
}
