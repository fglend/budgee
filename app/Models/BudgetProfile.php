<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetProfile extends Model
{
    protected $fillable = [
        'user_id',
        'active_allocation_template_id',
        'sync_id',
        'currency_code',
        'budget_method',
        'payday_day',
        'starts_on_day',
        'timezone',
        'preferences',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'payday_day' => 'integer',
            'starts_on_day' => 'integer',
            'preferences' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activeAllocationTemplate(): BelongsTo
    {
        return $this->belongsTo(AllocationTemplate::class, 'active_allocation_template_id');
    }
}
