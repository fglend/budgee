<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolloverRule extends Model
{
    protected $fillable = [
        'user_id',
        'source_template_item_id',
        'target_template_item_id',
        'target_vault_id',
        'sync_id',
        'name',
        'rollover_type',
        'maximum_amount',
        'is_active',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'maximum_amount' => 'decimal:2',
            'is_active' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sourceTemplateItem(): BelongsTo
    {
        return $this->belongsTo(AllocationTemplateItem::class, 'source_template_item_id');
    }

    public function targetTemplateItem(): BelongsTo
    {
        return $this->belongsTo(AllocationTemplateItem::class, 'target_template_item_id');
    }

    public function targetVault(): BelongsTo
    {
        return $this->belongsTo(Vault::class, 'target_vault_id');
    }
}
