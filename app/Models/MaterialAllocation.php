<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialAllocation extends Model
{
    protected $fillable = [
        'bom_header_id',
        'bom_line_item_id',
        'inventory_item_id',
        'project_id',
        'item_code',
        'description',
        'allocated_quantity',
        'allocated_to',
        'bom_reference_number',
        'allocated_by',
        'allocated_at',
    ];

    protected function casts(): array
    {
        return [
            'allocated_quantity' => 'decimal:3',
            'allocated_at' => 'datetime',
        ];
    }

    public function bomHeader(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class);
    }

    public function lineItem(): BelongsTo
    {
        return $this->belongsTo(BomLineItem::class, 'bom_line_item_id');
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
