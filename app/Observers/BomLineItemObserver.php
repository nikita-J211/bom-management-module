<?php

namespace App\Observers;

use App\Models\BomLineItem;
use RuntimeException;

class BomLineItemObserver
{
    public function updating(BomLineItem $bomLineItem): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        throw new RuntimeException('BOM line items are immutable and cannot be modified.');
    }

    public function deleting(BomLineItem $bomLineItem): void
    {
        throw new RuntimeException('BOM line items are immutable and cannot be deleted.');
    }
}
