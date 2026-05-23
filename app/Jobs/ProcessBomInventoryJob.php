<?php

namespace App\Jobs;

use App\Models\BomHeader;
use App\Services\Inventory\BomInventoryProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessBomInventoryJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $bomHeaderId) {}

    public function handle(BomInventoryProcessor $processor): void
    {
        $header = BomHeader::with(['lineItems', 'project'])->findOrFail($this->bomHeaderId);

        try {
            $processor->process($header);
        } catch (\Throwable $e) {
            Log::error('BOM inventory processing failed', [
                'bom_header_id' => $this->bomHeaderId,
                'error' => $e->getMessage(),
            ]);

            $header->update([
                'processing_status' => \App\Enums\BomProcessingStatus::Failed,
                'failure_reason' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
