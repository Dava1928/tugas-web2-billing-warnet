<?php

namespace App\Http\Controllers;

use App\Models\BillingPackage;
use App\Models\BillingSession;
use App\Models\Computer;
use App\Models\FnbItem;
use App\Models\PcCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(): View
    {
        $computers = Computer::with([
            'category',
            'activeSession.member',
            'activeSession.package',
            'activeSession.computer.category',
        ])
            ->orderBy('pc_number')
            ->get();

        $members = User::query()
            ->where('role', 'member')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone']);

        $packagesByCategory = BillingPackage::query()
            ->with('category:id,hourly_rate,member_hourly_rate')
            ->where('is_active', true)
            ->orderBy('duration_minutes')
            ->get(['id', 'pc_category_id', 'name', 'duration_minutes', 'price'])
            ->map(fn (BillingPackage $package) => [
                'id' => $package->id,
                'pc_category_id' => $package->pc_category_id,
                'name' => $package->name,
                'duration_minutes' => $package->duration_minutes,
                'price' => $package->price,
                'member_price' => $package->priceForMember(),
            ])
            ->groupBy('pc_category_id');

        $stats = [
            'available' => $computers->where('status', 'available')->count(),
            'in_use' => $computers->where('status', 'in_use')->count(),
            'maintenance' => $computers->where('status', 'maintenance')->count(),
            'activeSessions' => $computers->filter(fn (Computer $pc) => $pc->activeSession !== null)->count(),
        ];

        return view('billing.index', compact('computers', 'members', 'packagesByCategory', 'stats'));
    }

    public function startSession(Request $request): RedirectResponse
    {
        if ($request->input('billing_type') === 'open') {
            $request->merge(['billing_package_id' => null]);
        }

        $validated = $request->validate([
            'computer_id' => ['required', 'integer', 'exists:computers,id'],
            'customer_type' => ['required', Rule::in(['guest', 'member'])],
            'member_id' => ['required_if:customer_type,member', 'nullable', 'integer', 'exists:users,id'],
            'customer_name' => ['required_if:customer_type,guest', 'nullable', 'string', 'max:100'],
            'billing_type' => ['required', Rule::in(['package', 'open'])],
            'billing_package_id' => ['required_if:billing_type,package', 'nullable', 'integer', 'exists:billing_packages,id'],
        ], [
            'computer_id.required' => 'Unit PC wajib dipilih.',
            'computer_id.exists' => 'Unit PC yang dipilih tidak ditemukan.',
            'customer_type.required' => 'Tipe pelanggan wajib dipilih.',
            'customer_type.in' => 'Tipe pelanggan tidak valid.',
            'member_id.required_if' => 'Silakan pilih akun member terlebih dahulu.',
            'member_id.exists' => 'Akun member yang dipilih tidak ditemukan.',
            'customer_name.required_if' => 'Nama pelanggan tamu wajib diisi.',
            'customer_name.max' => 'Nama pelanggan maksimal 100 karakter.',
            'billing_type.required' => 'Jenis billing wajib dipilih.',
            'billing_type.in' => 'Jenis billing tidak valid.',
            'billing_package_id.required_if' => 'Paket billing wajib dipilih untuk mode Paket.',
            'billing_package_id.exists' => 'Paket billing yang dipilih tidak ditemukan.',
        ]);

        $result = DB::transaction(function () use ($validated) {
            $computer = Computer::with('category')
                ->where('id', $validated['computer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($computer->status !== 'available' || $computer->activeSession()->exists()) {
                return [
                    'status' => 'error',
                    'message' => "Unit {$computer->pc_number} sedang digunakan atau dalam status maintenance.",
                ];
            }

            $category = PcCategory::query()
                ->whereKey($computer->pc_category_id)
                ->lockForUpdate()
                ->firstOrFail();
            $computer->setRelation('category', $category);

            if ($validated['customer_type'] === 'member') {
                $member = User::query()
                    ->where('id', $validated['member_id'])
                    ->where('role', 'member')
                    ->first();

                if (! $member) {
                    return [
                        'status' => 'error',
                        'message' => 'Akun yang dipilih bukan merupakan akun member yang valid.',
                    ];
                }

                $memberId = $member->id;
                $customerName = $member->name;
                $appliedHourlyRate = (int) ($category->member_hourly_rate ?? $category->hourly_rate);
            } else {
                $memberId = null;
                $customerName = trim((string) $validated['customer_name']);
                $appliedHourlyRate = (int) $category->hourly_rate;
            }

            if ($validated['billing_type'] === 'package') {
                $package = BillingPackage::query()
                    ->with('category')
                    ->where('id', $validated['billing_package_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $package
                    || (int) $package->pc_category_id !== (int) $computer->pc_category_id
                    || ! $package->is_active
                ) {
                    return [
                        'status' => 'error',
                        'message' => 'Paket billing tidak sesuai dengan kategori PC atau sudah tidak aktif.',
                    ];
                }

                $billingPackageId = $package->id;
                $durationMinutes = (int) $package->duration_minutes;
                $pcTotalCost = $memberId !== null
                    ? $package->priceForMember($category)
                    : (int) $package->price;
            } else {
                $billingPackageId = null;
                $durationMinutes = 0;
                $pcTotalCost = 0;
            }

            do {
                $invoiceCode = 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
            } while (BillingSession::where('invoice_code', $invoiceCode)->exists());

            BillingSession::create([
                'invoice_code' => $invoiceCode,
                'computer_id' => $computer->id,
                'user_id' => Auth::id(),
                'member_id' => $memberId,
                'billing_package_id' => $billingPackageId,
                'customer_name' => $customerName,
                'billing_type' => $validated['billing_type'],
                'start_time' => now(),
                'end_time' => null,
                'duration_minutes' => $durationMinutes,
                'pc_total_cost' => $pcTotalCost,
                'fnb_total_cost' => 0,
                'grand_total' => $pcTotalCost,
                'payment_status' => 'unpaid',
                'session_status' => 'active',
            ]);

            $computer->update(['status' => 'in_use']);
            $rateFormatted = number_format($appliedHourlyRate, 0, ',', '.');

            return [
                'status' => 'success',
                'message' => "Sesi billing {$computer->pc_number} untuk {$customerName} berhasil dimulai (Invoice: {$invoiceCode}, Tarif dasar: Rp {$rateFormatted}/jam).",
            ];
        });

        return redirect()
            ->route('billing.index')
            ->with($result['status'], $result['message']);
    }

    public function show(BillingSession $session): View
    {
        $session->load([
            'computer.category',
            'operator',
            'member',
            'package',
            'fnbOrders.fnbItem',
        ]);

        $fnbItems = FnbItem::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('billing.show', compact('session', 'fnbItems'));
    }

    public function checkout(BillingSession $session): RedirectResponse
    {
        $result = DB::transaction(function () use ($session) {
            $lockedSession = BillingSession::with(['computer.category'])
                ->where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedComputer = Computer::where('id', $lockedSession->computer_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->session_status !== 'active') {
                return [
                    'status' => 'error',
                    'redirect' => 'show',
                    'session' => $lockedSession,
                    'message' => 'Sesi billing ini sudah diselesaikan sebelumnya.',
                ];
            }

            $endTime = now();
            $elapsedSeconds = max(0, (int) $lockedSession->start_time->diffInSeconds($endTime, false));
            $elapsedMinutes = max(1, (int) ceil($elapsedSeconds / 60));

            if ($lockedSession->billing_type === 'open') {
                $billableMinutes = max(15, $elapsedMinutes);
                $rawCost = ($billableMinutes / 60) * $lockedSession->applied_hourly_rate;
                $finalPcCost = (int) (ceil($rawCost / 500) * 500);
                $durationMinutes = $elapsedMinutes;
                $pcTotalCost = $finalPcCost;
            } else {
                $pcTotalCost = (int) $lockedSession->pc_total_cost;
                $durationMinutes = (int) $lockedSession->duration_minutes;
            }

            $fnbTotalCost = (int) $lockedSession->fnbOrders()->sum('subtotal');
            $grandTotal = $pcTotalCost + $fnbTotalCost;

            $lockedSession->update([
                'end_time' => $endTime,
                'duration_minutes' => $durationMinutes,
                'pc_total_cost' => $pcTotalCost,
                'fnb_total_cost' => $fnbTotalCost,
                'grand_total' => $grandTotal,
                'payment_status' => 'paid',
                'session_status' => 'completed',
            ]);

            $lockedComputer->update(['status' => 'available']);
            $formattedTotal = number_format($grandTotal, 0, ',', '.');

            return [
                'status' => 'success',
                'redirect' => 'index',
                'session' => $lockedSession,
                'message' => "Checkout berhasil! Invoice {$lockedSession->invoice_code} telah lunas dengan total pembayaran Rp {$formattedTotal}.",
            ];
        });

        if ($result['redirect'] === 'show') {
            return redirect()
                ->route('billing.show', $result['session'])
                ->with($result['status'], $result['message']);
        }

        return redirect()
            ->route('billing.index')
            ->with($result['status'], $result['message']);
    }

    public function receipt(BillingSession $session): View|RedirectResponse
    {
        $user = Auth::user();
        $isStaff = in_array($user->role, ['admin', 'operator'], true);
        $isOwnerMember = $user->role === 'member' && (int) $session->member_id === (int) $user->id;

        if (! $isStaff && ! $isOwnerMember) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat struk transaksi ini.');
        }

        if ($session->session_status !== 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Struk hanya dapat dicetak setelah sesi billing selesai.');
        }

        $session->load([
            'computer.category',
            'operator',
            'member',
            'package',
            'fnbOrders.fnbItem',
        ]);

        return view('billing.receipt', compact('session'));
    }
}
