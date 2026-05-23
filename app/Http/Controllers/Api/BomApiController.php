<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\BomParseException;
use App\Http\Controllers\Controller;
use App\Models\BomHeader;
use App\Models\Project;
use App\Services\Bom\BomUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BomApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', BomHeader::class);

        $boms = BomHeader::with('project')
            ->when($request->project_id, fn ($q) => $q->where('project_id', $request->project_id))
            ->latest('uploaded_at')
            ->paginate($request->integer('per_page', 15));

        return response()->json($boms);
    }

    public function store(Request $request, BomUploadService $uploadService): JsonResponse
    {
        $this->authorize('create', BomHeader::class);

        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'bom_file' => ['required', 'file', 'extensions:xls,xlsx,csv', 'max:10240'],
        ]);

        $project = Project::findOrFail($data['project_id']);

        try {
            $header = $uploadService->upload($project, $request->file('bom_file'), $request->user());
        } catch (BomParseException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'BOM uploaded. Inventory processing queued.',
            'data' => $header->load('lineItems'),
        ], 201);
    }

    public function show(BomHeader $bom): JsonResponse
    {
        $this->authorize('view', $bom);

        return response()->json($bom->load(['project', 'lineItems', 'intentBatch']));
    }

    public function status(BomHeader $bom): JsonResponse
    {
        $this->authorize('view', $bom);

        return response()->json([
            'id' => $bom->id,
            'processing_status' => $bom->processing_status->value,
            'total_lines' => $bom->total_lines,
            'processed_lines' => $bom->processed_lines,
            'progress_percent' => $bom->progressPercent(),
            'failure_reason' => $bom->failure_reason,
        ]);
    }
}
