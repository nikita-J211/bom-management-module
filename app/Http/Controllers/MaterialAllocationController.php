<?php

namespace App\Http\Controllers;

use App\Models\MaterialAllocation;
use Illuminate\View\View;

class MaterialAllocationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MaterialAllocation::class);

        $allocations = MaterialAllocation::with(['bomHeader', 'inventoryItem', 'lineItem'])
            ->latest('allocated_at')
            ->paginate(20);

        return view('allocations.index', compact('allocations'));
    }
}
