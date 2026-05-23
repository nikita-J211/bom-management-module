<?php

namespace App\Services\Inventory;

use App\Enums\BomProcessingStatus;
use App\Enums\InventoryStatus;
use App\Models\BomHeader;
use App\Models\BomLineItem;
use App\Notifications\MaterialAllocatedNotification;
use App\Notifications\PurchaseIntentCreatedNotification;
use App\Services\Audit\AuditLogger;
use App\Services\Procurement\PurchaseIntentService;
use App\Services\Procurement\MaterialAllocationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class BomInventoryProcessor
{
    public function __construct(
        private readonly InventoryMatchingService $matcher,
        private readonly PurchaseIntentService $purchaseIntents,
        private readonly MaterialAllocationService $allocations,
        private readonly AuditLogger $audit,
    ) {}

    public function process(BomHeader $header): void
    {
        $header->load(['lineItems', 'project']);

        DB::transaction(function () use ($header) {
            $batch = null;
            $processed = 0;

            foreach ($header->lineItems as $lineItem) {
                $inventory = $this->matcher->findForLineItem($lineItem);
                $available = $inventory ? (float) $inventory->availableQuantity() : 0.0;
                $required = (float) $lineItem->required_quantity;

                $status = InventoryStatus::fromQuantities($required, $available);
                $allocateQty = min($available, $required);
                $shortfall = max(0, $required - $available);

                BomLineItem::withoutEvents(function () use ($lineItem, $status, $available, $shortfall) {
                    $lineItem->update([
                        'inventory_status' => $status,
                        'available_quantity' => $available,
                        'allocated_quantity' => 0,
                        'shortfall_quantity' => $shortfall,
                    ]);
                });

                $this->audit->log('bom.inventory_checked', $lineItem, [
                    'status' => $status->value,
                    'available' => $available,
                    'required' => $required,
                ]);

                if ($allocateQty > 0 && $inventory) {
                    $allocation = $this->allocations->allocate(
                        $header,
                        $lineItem,
                        $inventory,
                        $allocateQty
                    );

                    BomLineItem::withoutEvents(fn () => $lineItem->update(['allocated_quantity' => $allocateQty]));

                    $department = $lineItem->allocated_to ?? $header->project->default_department;
                    $users = $this->allocations->notifyRecipients($department);
                    Notification::send($users, new MaterialAllocatedNotification($allocation));
                }

                if ($shortfall > 0) {
                    $batch ??= $this->purchaseIntents->createBatch($header);
                    $intent = $this->purchaseIntents->createIntent(
                        $header,
                        $lineItem,
                        $batch,
                        $available,
                        $shortfall
                    );

                    $purchaseUsers = $this->purchaseIntents->purchaseDepartmentUsers();
                    Notification::send($purchaseUsers, new PurchaseIntentCreatedNotification($intent, $batch));
                }

                $processed++;
                $header->update(['processed_lines' => $processed]);
            }

            if ($batch) {
                $batch->update(['intent_count' => $batch->intents()->count()]);
            }

            $header->update([
                'processing_status' => BomProcessingStatus::Completed,
                'processed_at' => now(),
            ]);

            $this->audit->log('bom.processing_completed', $header, [
                'processed_lines' => $processed,
            ]);
        });
    }
}
