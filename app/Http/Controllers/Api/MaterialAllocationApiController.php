<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaterialAllocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialAllocationApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $allocations = MaterialAllocation::with(['bomHeader', 'inventoryItem'])
            ->latest('allocated_at')
            ->paginate($request->integer('per_page', 20));

        return response()->json($allocations);
    }
}
