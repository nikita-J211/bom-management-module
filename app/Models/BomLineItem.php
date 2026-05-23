<?php

namespace App\Models;

use App\Enums\InventoryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BomLineItem extends Model
{
    protected $fillable = [
        'bom_header_id',
        'line_number',
        'part_number',
        'item_code',
        'description',
        'uom',
        'required_quantity',
        'specification',
        'allocated_to',
        'inventory_status',
        'available_quantity',
        'allocated_quantity',
        'shortfall_quantity',
    ];

    protected function casts(): array
    {
        return [
            'required_quantity' => 'decimal:3',
            'available_quantity' => 'decimal:3',
            'allocated_quantity' => 'decimal:3',
            'shortfall_quantity' => 'decimal:3',
            'inventory_status' => InventoryStatus::class,
        ];
    }

    public function bomHeader(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class);
    }

    public function purchaseIntent(): HasOne
    {
        return $this->hasOne(PurchaseIntent::class);
    }

    public function materialAllocation(): HasOne
    {
        return $this->hasOne(MaterialAllocation::class);
    }

    public function displayItemCode(): string
    {
        return $this->item_code ?: ($this->part_number ?: '—');
    }
}
