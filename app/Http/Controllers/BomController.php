<?php

namespace App\Http\Controllers;

use App\Exceptions\BomParseException;
use App\Models\BomHeader;
use App\Models\Project;
use App\Services\Bom\BomUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BomController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', BomHeader::class);

        $boms = BomHeader::with('project', 'uploader')
            ->when($request->project_id, fn ($q) => $q->where('project_id', $request->project_id))
            ->latest('uploaded_at')
            ->paginate(15);

        return view('bom.index', [
            'boms' => $boms,
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', BomHeader::class);

        return view('bom.upload', [
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, BomUploadService $uploadService): RedirectResponse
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
            return back()->withErrors(['bom_file' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('bom.show', $header)
            ->with('success', 'BOM uploaded successfully. Inventory check is running in the background.');
    }

    public function show(BomHeader $bom): View
    {
        $this->authorize('view', $bom);

        $bom->load(['project', 'uploader', 'intentBatch']);

        $lineItems = $bom->lineItems()->paginate(25);

        return view('bom.show', compact('bom', 'lineItems'));
    }

    public function status(BomHeader $bom)
    {
        $this->authorize('view', $bom);

        return response()->json([
            'id' => $bom->id,
            'processing_status' => $bom->processing_status->value,
            'total_lines' => $bom->total_lines,
            'processed_lines' => $bom->processed_lines,
            'progress_percent' => $bom->progressPercent(),
            'failure_reason' => $bom->failure_reason,
            'completed' => $bom->processing_status->value === 'completed',
        ]);
    }
}
