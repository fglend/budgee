<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetPeriod extends Model
{
    protected $fillable = [
        'user_id',
        'allocation_template_id',
        'sync_id',
        'name',
        'starts_on',
        'ends_on',
        'active_income_amount',
        'currency_code',
        'status',
        'closed_at',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'active_income_amount' => 'decimal:2',
            'closed_at' => 'datetime',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function allocationTemplate(): BelongsTo
    {
        return $this->belongsTo(AllocationTemplate::class);
    }

    public function buckets(): HasMany
    {
        return $this->hasMany(BudgetBucket::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function variances(): HasMany
    {
        return $this->hasMany(BudgetVariance::class);
    }

    public function accountSnapshots(): HasMany
    {
        return $this->hasMany(AccountSnapshot::class);
    }

    public function exportJobs(): HasMany
    {
        return $this->hasMany(ExportJob::class);
    }
}
