<div class="card border-0 shadow-sm" id="fnb-order-container">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="bi bi-cup-hot me-2 text-warning"></i>Pesanan Makanan &amp; Minuman (F&amp;B)</h5>
        @if ($session->session_status === 'active')
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-fnb-placeholder" disabled title="Fitur tambah pesanan F&amp;B akan diaktifkan pada Tahap 7">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pesanan F&amp;B (Tahap 7)
            </button>
        @endif
    </div>
    <div class="card-body p-0">
        @if ($session->fnbOrders->isEmpty())
            <div class="text-center py-4 px-3 text-muted"><i class="bi bi-bag-x fs-3 d-block mb-2"></i><div class="small">Belum ada pesanan F&amp;B pada sesi billing ini.</div></div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-4">Menu</th><th class="text-center">Qty</th><th class="text-end">Harga Satuan</th><th class="text-end">Subtotal</th><th class="text-center pe-4">Status</th></tr></thead>
                    <tbody>
                        @foreach ($session->fnbOrders as $order)
                            <tr>
                                <td class="ps-4"><div class="fw-semibold">{{ $order->fnbItem->name ?? 'Item Dihapus' }}</div><small class="text-muted text-capitalize">{{ $order->fnbItem->category ?? '-' }}</small></td>
                                <td class="text-center">{{ $order->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                <td class="text-center pe-4"><span class="badge {{ $order->order_status === 'delivered' ? 'bg-success-subtle text-success-emphasis border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }}">{{ $order->order_status === 'delivered' ? 'Diantar' : 'Pending' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="card-footer bg-light d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold text-muted">Subtotal Pesanan F&amp;B</span>
        <span class="fw-bold fs-6 text-dark">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span>
    </div>
</div>
