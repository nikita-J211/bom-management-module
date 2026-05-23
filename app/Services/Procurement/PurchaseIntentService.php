<?php

namespace App\Services\Procurement;

use App\Enums\PurchaseIntentStatus;
use App\Models\BomHeader;
use App\Models\BomLineItem;
use App\Models\PurchaseIntent;
use App\Models\PurchaseIntentBatch;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PurchaseIntentService
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function createBatch(BomHeader $header): PurchaseIntentBatch
    {
        $batch = PurchaseIntentBatch::create([
            'batch_number' => 'PIB-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'bom_header_id' => $header->id,
            'project_id' => $header->project_id,
        ]);

        $this->audit->log('purchase_intent.batch_created', $batch, [
            'bom_reference' => $header->reference_number,
        ]);

        return $batch;
    }

    public function createIntent(
        BomHeader $header,
        BomLineItem $lineItem,
        PurchaseIntentBatch $batch,
        float $available,
        float $shortfall,
    ): PurchaseIntent {
        $priority = match ($header->project->urgency) {
            'critical' => 'critical',
            'high' => 'high',
            'low' => 'low',
            default => 'normal',
        };

        $intent = PurchaseIntent::create([
            'purchase_intent_batch_id' => $batch->id,
            'bom_header_id' => $header->id,
            'bom_line_item_id' => $lineItem->id,
            'project_id' => $header->project_id,
            'bom_reference_number' => $header->reference_number,
            'item_code' => $lineItem->displayItemCode(),
            'description' => $lineItem->description,
            'specification' => $lineItem->specification,
            'required_quantity' => $lineItem->required_quantity,
            'available_quantity' => $available,
            'shortfall_quantity' => $shortfall,
            'priority' => $priority,
            'status' => PurchaseIntentStatus::Pending,
            'raised_at' => now(),
        ]);

        $this->audit->log('purchase_intent.raised', $intent, [
            'shortfall' => $shortfall,
            'batch' => $batch->batch_number,
        ]);

        return $intent;
    }

    /** @return Collection<int, User> */
    public function purchaseDepartmentUsers(): Collection
    {
        return User::role('Purchase Dept')->get();
    }
}
