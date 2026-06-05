<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportJob extends Model
{
    protected $fillable = [
        'user_id',
        'budget_period_id',
        'sync_id',
        'export_type',
        'status',
        'file_path',
        'failure_reason',
        'completed_at',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function budgetPeriod(): BelongsTo
    {
        return $this->belongsTo(BudgetPeriod::class);
    }
}
