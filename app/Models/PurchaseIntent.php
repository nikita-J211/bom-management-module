<?php

namespace App\Models;

use App\Enums\PurchaseIntentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseIntent extends Model
{
    protected $fillable = [
        'purchase_intent_batch_id',
        'bom_header_id',
        'bom_line_item_id',
        'project_id',
        'bom_reference_number',
        'item_code',
        'description',
        'specification',
        'required_quantity',
        'available_quantity',
        'shortfall_quantity',
        'priority',
        'status',
        'raised_at',
    ];

    protected function casts(): array
    {
        return [
            'required_quantity' => 'decimal:3',
            'available_quantity' => 'decimal:3',
            'shortfall_quantity' => 'decimal:3',
            'status' => PurchaseIntentStatus::class,
            'raised_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PurchaseIntentBatch::class, 'purchase_intent_batch_id');
    }

    public function bomHeader(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class);
    }

    public function lineItem(): BelongsTo
    {
        return $this->belongsTo(BomLineItem::class, 'bom_line_item_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
