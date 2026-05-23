<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseIntent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseIntentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PurchaseIntent::class);

        $intents = PurchaseIntent::with(['batch', 'project', 'bomHeader'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('raised_at')
            ->paginate($request->integer('per_page', 20));

        return response()->json($intents);
    }
}
