<?php

namespace App\Http\Controllers;

use App\Models\BillingPackage;
use App\Models\BillingSession;
use App\Models\Computer;
use App\Models\PcCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $totalComputers = Computer::count();
        $availableComputers = Computer::where('status', 'available')->count();
        $inUseComputers = Computer::where('status', 'in_use')->count();

        $computers = Computer::with('category')
            ->orderBy('pc_number')
            ->get();

        if ($user->role === 'member') {
            $categories = PcCategory::withCount([
                'computers',
                'computers as available_computers_count' => fn ($query) => $query->where('status', 'available'),
            ])
                ->orderBy('hourly_rate')
                ->get();

            $activePackages = BillingPackage::with('category')
                ->where('is_active', true)
                ->orderBy('pc_category_id')
                ->orderBy('duration_minutes')
                ->get();

            $myActiveSession = BillingSession::with(['computer.category', 'package'])
                ->where('member_id', $user->id)
                ->where('session_status', 'active')
                ->latest('start_time')
                ->first();

            $myTotalSessions = BillingSession::where('member_id', $user->id)->count();
            $myTotalMinutes = (int) BillingSession::where('member_id', $user->id)
                ->where('session_status', 'completed')
                ->sum('duration_minutes');
            $myTotalSpent = (int) BillingSession::where('member_id', $user->id)
                ->where('payment_status', 'paid')
                ->sum('grand_total');
            $myRecentSessions = BillingSession::with(['computer.category', 'package'])
                ->where('member_id', $user->id)
                ->latest('start_time')
                ->take(5)
                ->get();

            return view('dashboard.index', compact(
                'totalComputers',
                'availableComputers',
                'inUseComputers',
                'computers',
                'categories',
                'activePackages',
                'myActiveSession',
                'myTotalSessions',
                'myTotalMinutes',
                'myTotalSpent',
                'myRecentSessions'
            ));
        }

        $maintenanceComputers = Computer::where('status', 'maintenance')->count();
        $activeSessions = BillingSession::where('session_status', 'active')->count();
        $todayRevenue = BillingSession::where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('grand_total');
        $totalMembers = User::where('role', 'member')->count();

        return view('dashboard.index', compact(
            'totalComputers',
            'availableComputers',
            'inUseComputers',
            'maintenanceComputers',
            'activeSessions',
            'todayRevenue',
            'totalMembers',
            'computers'
        ));
    }
}
