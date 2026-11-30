<?php

namespace App\Http\Controllers;

use App\Models\BillingSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinancialReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'billing_type' => ['nullable', 'in:all,open,package'],
        ], [
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'end_date.date' => 'Tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal mulai.',
            'billing_type.in' => 'Filter mode billing tidak valid.',
        ]);

        $startDate = ! empty($validated['start_date'])
            ? $validated['start_date']
            : now()->startOfMonth()->toDateString();

        $endDate = ! empty($validated['end_date'])
            ? $validated['end_date']
            : now()->toDateString();

        $billingType = ! empty($validated['billing_type'])
            ? $validated['billing_type']
            : 'all';

        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        $baseQuery = BillingSession::query()
            ->where('session_status', 'completed')
            ->where('payment_status', 'paid')
            ->whereBetween('end_time', [$startDateTime, $endDateTime]);

        if ($billingType !== 'all') {
            $baseQuery->where('billing_type', $billingType);
        }

        $totalTransactions = (clone $baseQuery)->count();
        $totalPcRevenue = (int) (clone $baseQuery)->sum('pc_total_cost');
        $totalFnbRevenue = (int) (clone $baseQuery)->sum('fnb_total_cost');
        $totalGrandRevenue = (int) (clone $baseQuery)->sum('grand_total');

        $sessions = (clone $baseQuery)
            ->with(['computer.category', 'operator', 'member', 'package'])
            ->orderByDesc('end_time')
            ->paginate(15)
            ->withQueryString();

        return view('reports.financial', compact(
            'sessions',
            'startDate',
            'endDate',
            'billingType',
            'totalTransactions',
            'totalPcRevenue',
            'totalFnbRevenue',
            'totalGrandRevenue'
        ));
    }
}
