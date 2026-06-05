<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AllocationTemplate extends Model
{
    protected $fillable = [
        'user_id',
        'sync_id',
        'name',
        'slug',
        'description',
        'is_default',
        'is_active',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AllocationTemplateItem::class);
    }

    public function budgetPeriods(): HasMany
    {
        return $this->hasMany(BudgetPeriod::class);
    }

    public function budgetProfiles(): HasMany
    {
        return $this->hasMany(BudgetProfile::class, 'active_allocation_template_id');
    }
}
