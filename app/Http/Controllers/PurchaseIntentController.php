<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseIntentStatus;
use App\Models\PurchaseIntent;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseIntentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', PurchaseIntent::class);

        $intents = PurchaseIntent::with(['project', 'batch', 'bomHeader'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('raised_at')
            ->paginate(20);

        return view('purchase-intents.index', compact('intents'));
    }

    public function updateStatus(Request $request, PurchaseIntent $intent, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $intent);

        $data = $request->validate([
            'status' => ['required', 'in:pending,acknowledged,po_raised'],
        ]);

        $intent->update(['status' => PurchaseIntentStatus::from($data['status'])]);

        $audit->log('purchase_intent.status_updated', $intent, [
            'status' => $data['status'],
        ], $request->user());

        return back()->with('success', 'Purchase intent status updated.');
    }
}
