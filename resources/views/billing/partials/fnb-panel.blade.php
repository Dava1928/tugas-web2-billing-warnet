<div class="card border-0 shadow-sm" id="fnb-order-container">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="bi bi-cup-hot me-2 text-warning"></i>Pesanan Makanan &amp; Minuman (F&amp;B)</h5>
    </div>
    @if ($session->session_status === 'active')
        <div class="card-body border-bottom">
            <form action="{{ route('billing.fnb.store', $session->id) }}" method="POST" id="fnb-order-form">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-lg-7">
                        <label for="fnbItemSelect" class="form-label fw-semibold">Pilih Item F&amp;B</label>
                        <select name="fnb_item_id" id="fnbItemSelect" class="form-select @error('fnb_item_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Item --</option>
                            @foreach ($fnbItems as $item)
                                <option
                                    value="{{ $item->id }}"
                                    data-price="{{ $item->price }}"
                                    data-stock="{{ $item->stock }}"
                                    {{ $item->stock <= 0 ? 'disabled' : '' }}
                                    {{ (string) old('fnb_item_id') === (string) $item->id ? 'selected' : '' }}
                                >[{{ ucfirst($item->category) }}] {{ $item->name }} — Rp {{ number_format($item->price, 0, ',', '.') }} (Stok: {{ $item->stock }})</option>
                            @endforeach
                        </select>
                        @error('fnb_item_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label for="fnbQuantityInput" class="form-label fw-semibold">Jumlah</label>
                        <input
                            type="number"
                            name="quantity"
                            id="fnbQuantityInput"
                            class="form-control @error('quantity') is-invalid @enderror"
                            min="1"
                            max="50"
                            value="{{ old('quantity', 1) }}"
                            required
                        >
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-8 col-lg-3">
                        <div class="mb-2">
                            <div class="small text-muted">Estimasi Subtotal</div>
                            <span id="fnbPreviewSubtotal" class="fw-bold">Rp 0</span>
                            <small id="fnbStockHint" class="text-muted d-block"></small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Pesanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
    <div class="card-body p-0">
        @if ($session->fnbOrders->isEmpty())
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Menu F&amp;B</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada pesanan F&amp;B pada sesi billing ini.</td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Total Pesanan F&amp;B</th>
                            <th colspan="3" class="text-end pe-4">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Menu F&amp;B</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($session->fnbOrders as $order)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $order->fnbItem->name ?? 'Item Dihapus' }}</div>
                                    <span class="badge bg-secondary">{{ ucfirst($order->fnbItem->category ?? '-') }}</span>
                                </td>
                                <td class="text-center">{{ $order->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $order->order_status === 'delivered' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $order->order_status === 'delivered' ? 'Delivered' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    @if ($session->session_status === 'active' && $order->order_status === 'pending')
                                        <div class="d-inline-flex gap-1">
                                            <form action="{{ route('billing.fnb.deliver', [$session->id, $order->id]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-success btn-sm">Diantar</button>
                                            </form>
                                            <form
                                                action="{{ route('billing.fnb.destroy', [$session->id, $order->id]) }}"
                                                method="POST"
                                                data-confirm-message="Batalkan pesanan {{ $order->fnbItem->name ?? 'F&B' }}?"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Batal</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Total Pesanan F&amp;B</th>
                            <th colspan="3" class="text-end pe-4">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>
