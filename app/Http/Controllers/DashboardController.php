<?php

namespace App\Http\Controllers;

use App\Models\BillingSession;
use App\Models\Computer;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalComputers = Computer::count();
        $availableComputers = Computer::where('status', 'available')->count();
        $inUseComputers = Computer::where('status', 'in_use')->count();
        $maintenanceComputers = Computer::where('status', 'maintenance')->count();
        $activeSessions = BillingSession::where('session_status', 'active')->count();
        $todayRevenue = BillingSession::where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('grand_total');

        $computers = Computer::with('pcCategory')
            ->orderBy('pc_number')
            ->get();

        return view('dashboard.index', compact(
            'totalComputers',
            'availableComputers',
            'inUseComputers',
            'maintenanceComputers',
            'activeSessions',
            'todayRevenue',
            'computers'
        ));
    }
}
