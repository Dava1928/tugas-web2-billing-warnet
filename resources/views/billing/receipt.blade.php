<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $session->invoice_code }}</title>

    <!-- Google Fonts: Space Grotesk, Plus Jakarta Sans, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Centralized NETZONE OS Theme & Print Isolation Engine -->
    <link rel="stylesheet" href="{{ asset('css/netzone-theme.css') }}">
</head>
<body>
    <main class="nz-ticket-shell">
        <!-- Top Control Bar (Tersembunyi saat dicetak) -->
        <div class="nz-ticket-controls d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 d-print-none">
            @if(auth()->user()->role === 'member')
                <a href="{{ route('member.sessions.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            @else
                <a href="{{ route('billing.show', $session->id) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            @endif

            <button type="button" class="btn nz-btn-cyber fw-semibold px-4" data-action="print-page">
                <i class="bi bi-printer me-1"></i> Cetak Struk / Simpan PDF
            </button>
        </div>

        <!-- Dual-Mode Esports Pass & Thermal Receipt Card -->
        <article class="nz-ticket-card" aria-label="Nota Pembayaran Resmi">
            <div class="nz-auth-laser-bar"></div>

            <div class="p-4">
                <!-- Header Tiket -->
                <div class="text-center pb-3 border-bottom border-secondary border-opacity-25 mb-3">
                    <div class="d-inline-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-pc-display-horizontal fs-4 text-info"></i>
                        <span class="nz-heading fw-bold fs-3 text-white">NETZONE BILLING</span>
                    </div>
                    <div class="nz-mono small text-secondary text-uppercase mb-3">
                        OFFICIAL ARENA TRANSACTION RECEIPT
                    </div>

                    <div class="nz-hud-pit py-2 px-3 mb-3">
                        <div class="nz-mono small text-secondary">KODE INVOICE</div>
                        <div class="nz-mono fw-bold fs-5 text-info">{{ $session->invoice_code }}</div>
                        <div class="nz-mono small text-secondary">
                            Selesai: {{ $session->end_time?->format('d M Y, H:i:s') ?? '-' }}
                        </div>
                    </div>

                    @if($session->payment_status === 'paid')
                        <span class="nz-stamp-paid">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>LUNAS // PAID</span>
                        </span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2 nz-mono">
                            BELUM LUNAS // UNPAID
                        </span>
                    @endif
                </div>

                <!-- Grid Metadata Sesi -->
                <div class="row g-3 small mb-2">
                    <div class="col-6">
                        <div class="text-secondary">Pelanggan</div>
                        <div class="fw-bold text-white">{{ $session->customer_name }}</div>
                        <span class="badge {{ $session->member_id ? 'nz-badge-vip' : 'bg-secondary' }} mt-1">
                            {{ $session->member_id ? 'MEMBER' : 'TAMU' }}
                        </span>
                    </div>
                    <div class="col-6 text-end">
                        <div class="text-secondary">Operator Kasir</div>
                        <div class="fw-semibold text-white">{{ $session->operator->name ?? '-' }}</div>
                    </div>

                    <div class="col-6">
                        <div class="text-secondary">Unit &amp; Kategori PC</div>
                        <div class="fw-bold nz-mono text-white">{{ $session->computer->pc_number ?? '-' }}</div>
                        <div class="text-secondary">{{ $session->computer->category->name ?? '-' }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="text-secondary">Mode Billing</div>
                        <div class="fw-semibold text-white">
                            @if($session->billing_type === 'package')
                                Paket &mdash; {{ $session->package->name ?? '-' }}
                            @else
                                Open Billing (Per Jam)
                            @endif
                        </div>
                    </div>

                    <div class="col-8">
                        <div class="text-secondary">Waktu Mulai &ndash; Selesai</div>
                        <div class="fw-semibold nz-mono text-white">
                            {{ $session->start_time?->format('d M Y, H:i:s') ?? '-' }}
                            &ndash;
                            {{ $session->end_time?->format('H:i:s') ?? '-' }}
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="text-secondary">Durasi</div>
                        <div class="fw-bold nz-mono text-white">{{ $session->duration_minutes ?? 0 }} Menit</div>
                    </div>
                </div>

                <!-- Garis Sobekan Tiket -->
                <div class="nz-ticket-perforation" aria-hidden="true"></div>

                <!-- Rincian Tagihan PC & Kantin F&B -->
                <div class="mb-3">
                    <div class="nz-mono small text-secondary text-uppercase mb-2">Rincian Sewa Unit PC</div>
                    <div class="nz-hud-pit d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-semibold text-white small">
                                {{ $session->computer->pc_number ?? 'PC' }}
                                ({{ $session->billing_type === 'package' ? 'Paket ' . ($session->package->name ?? '') : 'Open Billing' }})
                            </div>
                            <small class="nz-mono text-secondary">
                                {{ $session->duration_minutes ?? 0 }} mnt &bull; Tarif Rp {{ number_format($session->applied_hourly_rate, 0, ',', '.') }}/jam
                            </small>
                        </div>
                        <div class="fw-bold nz-mono text-white">
                            Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="nz-mono small text-secondary text-uppercase mb-2">Rincian Kantin F&amp;B</div>
                    @if($session->fnbOrders->isEmpty())
                        <div class="nz-hud-pit text-secondary small fst-italic mb-3">
                            Tidak ada pesanan makanan/minuman pada sesi ini.
                        </div>
                    @else
                        <div class="table-responsive nz-table-console rounded border border-secondary border-opacity-25 mb-3">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Menu F&amp;B</th>
                                        <th class="text-center">Qty &times; Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($session->fnbOrders as $order)
                                        <tr>
                                            <td class="fw-semibold text-white small">{{ $order->fnbItem->name ?? 'Item F&B' }}</td>
                                            <td class="text-center nz-mono small text-secondary">
                                                {{ $order->quantity }} &times; Rp {{ number_format($order->unit_price, 0, ',', '.') }}
                                            </td>
                                            <td class="text-end nz-mono fw-semibold text-white small">
                                                Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- Ringkasan Nominal -->
                    <div class="nz-hud-pit">
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span class="text-secondary">Biaya Sewa PC</span>
                            <span class="nz-mono fw-semibold text-white">Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                            <span class="text-secondary">Subtotal Kantin F&amp;B</span>
                            <span class="nz-mono fw-semibold text-white">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-1">
                            <span class="fw-bold text-white">GRAND TOTAL</span>
                            <span class="fw-bold fs-4 nz-mono text-info">Rp {{ number_format($session->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Tiket & Pure-CSS Barcode -->
                <div class="text-center border-top border-secondary border-opacity-25 pt-3 mt-3">
                    <div class="nz-ticket-barcode mb-2" aria-hidden="true"></div>
                    <div class="nz-mono small text-secondary mb-2">{{ $session->invoice_code }}</div>
                    <p class="small text-secondary mb-0">
                        Terima kasih telah bermain di <strong class="text-white">NETZONE BILLING</strong>. Simpan struk ini sebagai bukti pembayaran resmi.
                    </p>
                </div>
            </div>
        </article>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/print-helper.js') }}"></script>
</body>
</html>
