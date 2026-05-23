<?php

namespace App\Services\Inventory;

use App\Models\BomLineItem;
use App\Models\InventoryItem;

class InventoryMatchingService
{
    public function findForLineItem(BomLineItem $lineItem): ?InventoryItem
    {
        if ($lineItem->item_code) {
            $byCode = InventoryItem::query()
                ->where('item_code', $lineItem->item_code)
                ->orWhere('part_number', $lineItem->item_code)
                ->first();

            if ($byCode) {
                return $byCode;
            }
        }

        if ($lineItem->part_number) {
            return InventoryItem::query()
                ->where('item_code', $lineItem->part_number)
                ->orWhere('part_number', $lineItem->part_number)
                ->first();
        }

        return null;
    }
}
