<?php

namespace App\Services\Procurement;

use App\Models\BomHeader;
use App\Models\BomLineItem;
use App\Models\InventoryItem;
use App\Models\MaterialAllocation;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Support\Collection;

class MaterialAllocationService
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function allocate(
        BomHeader $header,
        BomLineItem $lineItem,
        InventoryItem $inventory,
        float $quantity,
    ): MaterialAllocation {
        $inventory->increment('quantity_reserved', (int) ceil($quantity));

        $allocation = MaterialAllocation::create([
            'bom_header_id' => $header->id,
            'bom_line_item_id' => $lineItem->id,
            'inventory_item_id' => $inventory->id,
            'project_id' => $header->project_id,
            'item_code' => $lineItem->displayItemCode(),
            'description' => $lineItem->description,
            'allocated_quantity' => $quantity,
            'allocated_to' => $lineItem->allocated_to ?? $header->project->default_department,
            'bom_reference_number' => $header->reference_number,
            'allocated_by' => 'System – Auto',
            'allocated_at' => now(),
        ]);

        $this->audit->log('material.allocated', $allocation, [
            'quantity' => $quantity,
            'inventory_item' => $inventory->item_code,
        ]);

        return $allocation;
    }

    /** @return Collection<int, User> */
    public function notifyRecipients(string $department): Collection
    {
        $roleMap = [
            'Service Engineer' => 'Engineer',
            'Design Team' => 'Engineer',
            'Production' => 'Engineer',
            'Store Manager' => 'Store Manager',
        ];

        $role = $roleMap[$department] ?? 'Engineer';

        $users = User::role($role)->get();

        if ($users->isEmpty()) {
            return User::role('Admin')->get();
        }

        return $users;
    }
}
