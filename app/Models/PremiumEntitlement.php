<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PremiumEntitlement extends Model
{
    protected $fillable = [
        'user_id',
        'sync_id',
        'plan_code',
        'status',
        'source',
        'external_reference',
        'amount_paid',
        'currency_code',
        'starts_at',
        'ends_at',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
