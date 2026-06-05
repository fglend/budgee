<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialAccount extends Model
{
    protected $fillable = [
        'user_id',
        'sync_id',
        'name',
        'institution_name',
        'account_type',
        'current_balance',
        'credit_limit',
        'billing_day',
        'due_day',
        'currency_code',
        'is_active',
        'meta',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'current_balance' => 'decimal:2',
            'credit_limit' => 'decimal:2',
            'billing_day' => 'integer',
            'due_day' => 'integer',
            'is_active' => 'boolean',
            'meta' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(AccountSnapshot::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function destinationTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'destination_financial_account_id');
    }

    public function vaults(): HasMany
    {
        return $this->hasMany(Vault::class);
    }
}
