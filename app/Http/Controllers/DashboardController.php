<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = now()->startOfMonth();

        // Documents created this month
        $documentsThisMonth = PurchaseRequest::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Documents approved
        $documentsApproved = PurchaseRequest::where('status', 'approved')->count();

        // Documents pending approval
        $documentsPending = PurchaseRequest::where('status', 'pending')->count();

        // Documents rejected
        $documentsRejected = PurchaseRequest::where('status', 'rejected')->count();

        // Open documents per department
        $documentsPerDepartment = PurchaseRequest::select('department', DB::raw('count(*) as total'))
            ->where('status', 'pending')
            ->groupBy('department')
            ->get();

        return view('dashboard', compact(
            'documentsThisMonth',
            'documentsApproved',
            'documentsPending',
            'documentsRejected',
            'documentsPerDepartment'
        ));
    }
}
