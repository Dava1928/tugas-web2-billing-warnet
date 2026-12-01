<div class="d-flex flex-column gap-4" id="fnb-order-container">
    @if ($session->session_status === 'active')
        {{-- Form Tambah Pesanan F&B --}}
        <div class="nz-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-bag-plus text-info"></i>
                    <span>Tambah Pesanan Baru</span>
                </h6>
                <span class="nz-mono small text-secondary">{{ $session->invoice_code }}</span>
            </div>

            {{-- Filter Kategori Menu Cepat --}}
            <div class="d-flex flex-wrap gap-1 mb-3" role="group" aria-label="Filter Kategori Menu F&B">
                <button type="button" class="nz-filter-pill is-active" data-fnb-category-filter="all">Semua</button>
                <button type="button" class="nz-filter-pill" data-fnb-category-filter="makanan">Makanan</button>
                <button type="button" class="nz-filter-pill" data-fnb-category-filter="minuman">Minuman</button>
                <button type="button" class="nz-filter-pill" data-fnb-category-filter="snack">Snack</button>
            </div>

            <form action="{{ route('billing.fnb.store', $session->id) }}" method="POST" id="fnb-order-form">
                @csrf

                <div class="mb-3">
                    <label for="fnbItemSelect" class="form-label fw-semibold small text-secondary">Pilih Item F&amp;B</label>
                    <select name="fnb_item_id" id="fnbItemSelect" class="form-select @error('fnb_item_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Item --</option>
                        @foreach ($fnbItems as $item)
                            <option
                                value="{{ $item->id }}"
                                data-category="{{ $item->category }}"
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

                <div class="row g-3 align-items-end mb-3">
                    <div class="col-6">
                        <label for="fnbQuantityInput" class="form-label fw-semibold small text-secondary">Jumlah</label>
                        <div class="input-group nz-qty-stepper">
                            <button type="button" class="btn" data-qty-step="-1" aria-label="Kurangi jumlah">
                                <i class="bi bi-dash"></i>
                            </button>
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
                            <button type="button" class="btn" data-qty-step="1" aria-label="Tambah jumlah">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        @error('quantity')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <div class="nz-hud-pit py-2 px-3">
                            <div class="small text-secondary">Estimasi Subtotal</div>
                            <span id="fnbPreviewSubtotal" class="fw-bold nz-mono text-info">Rp 0</span>
                        </div>
                    </div>
                </div>

                <small id="fnbStockHint" class="text-secondary d-block mb-3"></small>

                <button type="submit" class="btn nz-btn-cyber w-100 fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Pesanan ke Sesi
                </button>
            </form>
        </div>
    @endif

    {{-- Daftar Tiket Pesanan F&B --}}
    <div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold text-white mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-receipt text-warning"></i>
                <span>Antrean &amp; Daftar Pesanan ({{ $session->fnbOrders->count() }})</span>
            </h6>
            <span class="nz-mono fw-bold text-warning">
                Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}
            </span>
        </div>

        @if ($session->fnbOrders->isEmpty())
            <div class="nz-hud-pit text-center py-4 text-secondary">
                <i class="bi bi-cup-hot fs-3 d-block mb-2 text-warning"></i>
                Belum ada pesanan F&amp;B pada sesi billing ini.
            </div>
        @else
            <div class="d-flex flex-column gap-2 mb-3">
                @foreach ($session->fnbOrders as $order)
                    <article class="nz-order-ticket {{ $order->order_status === 'delivered' ? 'is-delivered' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="min-w-0">
                                <div class="fw-bold text-white">{{ $order->fnbItem->name ?? 'Item Dihapus' }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                    <span class="badge bg-secondary">{{ ucfirst($order->fnbItem->category ?? '-') }}</span>
                                    <span class="nz-mono small text-secondary">
                                        {{ $order->quantity }} &times; Rp {{ number_format($order->unit_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <span class="badge {{ $order->order_status === 'delivered' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $order->order_status === 'delivered' ? 'DELIVERED' : 'PENDING' }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top border-secondary border-opacity-25 pt-2">
                            <div class="nz-mono fw-bold text-info">
                                Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                            </div>

                            @if ($session->session_status === 'active' && $order->order_status === 'pending')
                                <div class="d-inline-flex gap-1">
                                    <form action="{{ route('billing.fnb.deliver', [$session->id, $order->id]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-check2 me-1"></i>Diantar
                                        </button>
                                    </form>
                                    <form
                                        action="{{ route('billing.fnb.destroy', [$session->id, $order->id]) }}"
                                        method="POST"
                                        data-confirm-message="Batalkan pesanan {{ $order->fnbItem->name ?? 'F&B' }}?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-lg me-1"></i>Batal
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="small text-secondary">Selesai diproses</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="nz-hud-pit d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-secondary">Total Pesanan F&amp;B</span>
                <span class="fw-bold fs-6 nz-mono text-warning">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span>
            </div>
        @endif
    </div>
</div>
