<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $companyId = Auth::user()->company_id;

        // Total Leads
        $totalLeads = Lead::where('company_id',$companyId)->count();

        // Leads by status
        $statusCount = Lead::where('company_id',$companyId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count','status');

        // Optional: percentage closed
        $closed = $statusCount['closed'] ?? 0;
        $closedPercent = $totalLeads > 0 ? round(($closed / $totalLeads)*100,2) : 0;

        return response()->json([
            'total_leads' => $totalLeads,
            'status_count' => $statusCount,
            'closed_percentage' => $closedPercent
        ]);
    }
}
