<?php

namespace App\Services\Bom;

use App\Enums\BomProcessingStatus;
use App\Exceptions\BomParseException;
use App\Jobs\ProcessBomInventoryJob;
use App\Models\BomHeader;
use App\Models\BomLineItem;
use App\Models\Project;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BomUploadService
{
    public function __construct(
        private readonly BomParserService $parser,
        private readonly AuditLogger $audit,
    ) {}

    public function upload(Project $project, UploadedFile $file, User $user): BomHeader
    {
        $parsed = $this->parser->parse($file);

        return DB::transaction(function () use ($project, $file, $user, $parsed) {
            $reference = $parsed['metadata']['bom_number']
                ?? 'BOM-'.$project->code.'-'.now()->format('YmdHis');

            $version = (int) BomHeader::query()
                ->where('project_id', $project->id)
                ->where('reference_number', $reference)
                ->max('version') + 1;

            $path = $file->storeAs(
                'boms/'.$project->id,
                Str::uuid().'.'.$file->getClientOriginalExtension(),
                'local'
            );

            $header = BomHeader::create([
                'project_id' => $project->id,
                'reference_number' => $reference,
                'version' => max(1, $version),
                'original_filename' => $file->getClientOriginalName(),
                'stored_path' => $path,
                'format_detected' => $parsed['format'],
                'processing_status' => BomProcessingStatus::Parsed,
                'total_lines' => count($parsed['lines']),
                'processed_lines' => 0,
                'metadata' => $parsed['metadata'],
                'uploaded_by' => $user->id,
                'uploaded_at' => now(),
            ]);

            foreach ($parsed['lines'] as $line) {
                BomLineItem::create([
                    'bom_header_id' => $header->id,
                    'line_number' => $line['line_number'],
                    'part_number' => $line['part_number'],
                    'item_code' => $line['item_code'],
                    'description' => $line['description'],
                    'uom' => $line['uom'],
                    'required_quantity' => $line['required_quantity'],
                    'specification' => $line['specification'],
                    'allocated_to' => $line['allocated_to'] ?? $project->default_department,
                ]);
            }

            $this->audit->log('bom.uploaded', $header, [
                'filename' => $file->getClientOriginalName(),
                'lines' => count($parsed['lines']),
                'format' => $parsed['format'],
            ], $user);

            $header->update(['processing_status' => BomProcessingStatus::Processing]);
            ProcessBomInventoryJob::dispatch($header->id);

            return $header->fresh(['lineItems', 'project']);
        });
    }
}
