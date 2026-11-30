<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $session->invoice_code }}</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-7">
                <!-- Tombol Aksi (Tersembunyi saat dicetak) -->
                <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
                    @if(auth()->user()->role === 'member')
                        <a href="{{ route('member.sessions.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    @else
                        <a href="{{ route('billing.show', $session->id) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    @endif

                    <button type="button" class="btn btn-primary fw-semibold" data-action="print-page">
                        <i class="bi bi-printer me-1"></i> Cetak Struk / Nota
                    </button>
                </div>

                <!-- Kartu Nota Pembayaran -->
                <div class="card border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <!-- Header Warnet -->
                        <div class="text-center border-bottom pb-4 mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-3 px-3 py-2 mb-2">
                                <i class="bi bi-pc-display-horizontal fs-4 me-2 text-info"></i>
                                <span class="fw-bold fs-4">NETZONE BILLING</span>
                            </div>
                            <p class="text-muted small mb-2">Esports &amp; Warnet Management System — Nota Pembayaran Resmi</p>
                            @if($session->payment_status === 'paid')
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="bi bi-patch-check-fill me-1"></i> LUNAS
                                </span>
                            @else
                                <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                    BELUM LUNAS
                                </span>
                            @endif
                        </div>

                        <!-- Info Invoice & Transaksi -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="small text-muted">Kode Invoice</div>
                                <div class="fw-bold font-monospace">{{ $session->invoice_code }}</div>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <div class="small text-muted">Tanggal &amp; Jam Selesai</div>
                                <div class="fw-semibold">{{ $session->end_time?->format('d M Y, H:i:s') ?? '-' }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="small text-muted">Pelanggan</div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold">{{ $session->customer_name }}</span>
                                    @if($session->member_id)
                                        <span class="badge bg-success">MEMBER</span>
                                    @else
                                        <span class="badge bg-secondary">TAMU</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <div class="small text-muted">Operator Kasir</div>
                                <div class="fw-semibold">{{ $session->operator->name ?? '-' }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="small text-muted">Unit &amp; Kategori PC</div>
                                <div class="fw-semibold">
                                    {{ $session->computer->pc_number ?? '-' }}
                                    <span class="text-muted">({{ $session->computer->category->name ?? '-' }})</span>
                                </div>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <div class="small text-muted">Mode Billing</div>
                                <div class="fw-semibold">
                                    @if($session->billing_type === 'package')
                                        Paket — {{ $session->package->name ?? '-' }}
                                    @else
                                        Open Billing (Per Jam)
                                    @endif
                                </div>
                            </div>

                            <div class="col-sm-8">
                                <div class="small text-muted">Waktu Mulai &ndash; Selesai</div>
                                <div class="fw-semibold">
                                    {{ $session->start_time?->format('d M Y, H:i:s') ?? '-' }}
                                    &ndash;
                                    {{ $session->end_time?->format('H:i:s') ?? '-' }}
                                </div>
                            </div>
                            <div class="col-sm-4 text-sm-end">
                                <div class="small text-muted">Durasi Total</div>
                                <div class="fw-bold">{{ $session->duration_minutes ?? 0 }} Menit</div>
                            </div>
                        </div>

                        <!-- Rincian Penggunaan PC -->
                        <div class="border-top pt-3 mb-4">
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Rincian Penggunaan PC</h6>
                            <div class="d-flex justify-content-between align-items-center bg-light rounded p-3 border">
                                <div>
                                    <div class="fw-semibold">
                                        Billing {{ $session->computer->pc_number ?? 'PC' }}
                                        ({{ $session->billing_type === 'package' ? 'Paket ' . ($session->package->name ?? '') : 'Open Billing' }})
                                    </div>
                                    <small class="text-muted">
                                        Durasi {{ $session->duration_minutes ?? 0 }} menit &bull;
                                        Tarif Rp {{ number_format($session->applied_hourly_rate, 0, ',', '.') }}/jam
                                    </small>
                                </div>
                                <div class="fw-bold">
                                    Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <!-- Rincian Pesanan F&B -->
                        <div class="border-top pt-3 mb-4">
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Rincian Pesanan Kantin F&amp;B</h6>
                            @if($session->fnbOrders->isEmpty())
                                <p class="text-muted small mb-0 fst-italic">Tidak ada pesanan makanan/minuman pada sesi ini.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Item</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Harga Satuan</th>
                                                <th class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($session->fnbOrders as $order)
                                                <tr>
                                                    <td>{{ $order->fnbItem->name ?? 'Item F&B' }}</td>
                                                    <td class="text-center">{{ $order->quantity }}</td>
                                                    <td class="text-end">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                                                    <td class="text-end fw-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <!-- Ringkasan Total Pembayaran -->
                        <div class="border-top pt-3">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Biaya Penggunaan PC</span>
                                    <span class="fw-semibold">Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Total Pesanan F&amp;B</span>
                                    <span class="fw-semibold">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-3 bg-light border rounded mt-2">
                                    <span class="fw-bold fs-5">GRAND TOTAL</span>
                                    <span class="fw-bold fs-4 text-primary">Rp {{ number_format($session->grand_total, 0, ',', '.') }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="text-center text-muted small border-top pt-3 mt-4">
                            Terima kasih telah bermain di <strong>NETZONE BILLING</strong>. Simpan struk ini sebagai bukti pembayaran yang sah.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/print-helper.js') }}"></script>
</body>
</html>
