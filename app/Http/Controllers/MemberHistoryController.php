<?php

namespace App\Http\Controllers;

use App\Models\BillingSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberHistoryController extends Controller
{
    public function index(): View
    {
        $memberId = Auth::id();
        $baseQuery = BillingSession::where('member_id', $memberId);

        $totalSessions = (clone $baseQuery)->count();
        $totalCompletedMinutes = (int) (clone $baseQuery)
            ->where('session_status', 'completed')
            ->sum('duration_minutes');
        $totalSpent = (int) (clone $baseQuery)
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $sessions = BillingSession::with(['computer.category', 'package', 'fnbOrders.fnbItem'])
            ->where('member_id', $memberId)
            ->latest('start_time')
            ->paginate(10);

        return view('member.sessions', compact(
            'sessions',
            'totalSessions',
            'totalCompletedMinutes',
            'totalSpent'
        ));
    }
}
