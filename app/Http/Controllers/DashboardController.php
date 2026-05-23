<?php

namespace App\Http\Controllers;

use App\Models\BomHeader;
use App\Models\MaterialAllocation;
use App\Models\PurchaseIntent;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'stats' => [
                'total_boms' => BomHeader::count(),
                'intents_pending' => PurchaseIntent::where('status', 'pending')->count(),
                'allocations_made' => MaterialAllocation::count(),
            ],
            'recentBoms' => BomHeader::with('project')->latest()->limit(5)->get(),
        ]);
    }
}
