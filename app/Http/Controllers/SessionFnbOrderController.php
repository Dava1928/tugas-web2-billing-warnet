<?php

namespace App\Http\Controllers;

use App\Models\BillingSession;
use App\Models\FnbItem;
use App\Models\SessionFnbOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionFnbOrderController extends Controller
{
    public function store(Request $request, BillingSession $session): RedirectResponse
    {
        $validated = $request->validate([
            'fnb_item_id' => ['required', 'exists:fnb_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'fnb_item_id.required' => 'Item F&B wajib dipilih.',
            'fnb_item_id.exists' => 'Item F&B yang dipilih tidak ditemukan.',
            'quantity.required' => 'Jumlah pesanan wajib diisi.',
            'quantity.integer' => 'Jumlah pesanan harus berupa angka bulat.',
            'quantity.min' => 'Jumlah pesanan minimal 1.',
            'quantity.max' => 'Jumlah pesanan maksimal 50.',
        ]);

        $result = DB::transaction(function () use ($validated, $session) {
            $lockedSession = BillingSession::where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->session_status !== 'active') {
                return [
                    'status' => 'error',
                    'message' => 'Pesanan F&B hanya dapat ditambahkan ke sesi yang masih aktif.',
                ];
            }

            $fnbItem = FnbItem::where('id', $validated['fnb_item_id'])
                ->lockForUpdate()
                ->firstOrFail();
            $quantity = (int) $validated['quantity'];

            if ($fnbItem->stock < $quantity) {
                return [
                    'status' => 'error',
                    'message' => "Stok {$fnbItem->name} tidak mencukupi (tersisa {$fnbItem->stock}).",
                ];
            }

            $fnbItem->stock -= $quantity;
            $fnbItem->save();

            SessionFnbOrder::create([
                'billing_session_id' => $lockedSession->id,
                'fnb_item_id' => $fnbItem->id,
                'quantity' => $quantity,
                'unit_price' => $fnbItem->price,
                'subtotal' => $fnbItem->price * $quantity,
                'order_status' => 'pending',
            ]);

            $fnbTotal = (int) $lockedSession->fnbOrders()->sum('subtotal');
            $lockedSession->fnb_total_cost = $fnbTotal;
            $lockedSession->grand_total = (int) $lockedSession->pc_total_cost + $fnbTotal;
            $lockedSession->save();

            return [
                'status' => 'success',
                'message' => "Pesanan {$fnbItem->name} berhasil ditambahkan.",
            ];
        });

        return redirect()
            ->route('billing.show', $session->id)
            ->with($result['status'], $result['message']);
    }

    public function markDelivered(BillingSession $session, SessionFnbOrder $order): RedirectResponse
    {
        abort_unless((int) $order->billing_session_id === (int) $session->id, 404);

        $order->order_status = 'delivered';
        $order->save();

        return redirect()
            ->route('billing.show', $session->id)
            ->with('success', 'Pesanan F&B berhasil ditandai sudah diantar.');
    }

    public function destroy(BillingSession $session, SessionFnbOrder $order): RedirectResponse
    {
        abort_unless((int) $order->billing_session_id === (int) $session->id, 404);

        $result = DB::transaction(function () use ($session, $order) {
            $lockedSession = BillingSession::where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedOrder = SessionFnbOrder::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedSession->session_status !== 'active'
                || $lockedOrder->order_status !== 'pending'
            ) {
                return [
                    'status' => 'error',
                    'message' => 'Pesanan tidak dapat dibatalkan karena sesi sudah selesai atau pesanan sudah diantar.',
                ];
            }

            $fnbItem = FnbItem::where('id', $lockedOrder->fnb_item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $fnbItem->stock += $lockedOrder->quantity;
            $fnbItem->save();
            $lockedOrder->delete();

            $fnbTotal = (int) $lockedSession->fnbOrders()->sum('subtotal');
            $lockedSession->fnb_total_cost = $fnbTotal;
            $lockedSession->grand_total = (int) $lockedSession->pc_total_cost + $fnbTotal;
            $lockedSession->save();

            return [
                'status' => 'success',
                'message' => 'Pesanan F&B berhasil dibatalkan dan stok telah dikembalikan.',
            ];
        });

        return redirect()
            ->route('billing.show', $session->id)
            ->with($result['status'], $result['message']);
    }
}
