@extends('layouts.app')

@section('title', 'Detail Sesi Billing - ' . $session->invoice_code)
@section('page-title', 'Station Chronometer & Cashier HUD')

@section('content')
@php
    $isVip = str_contains(strtolower($session->computer->category->name ?? ''), 'vip');
    $pendingOrdersCount = $session->fnbOrders->where('order_status', 'pending')->count();
    $deliveredOrdersCount = $session->fnbOrders->where('order_status', 'delivered')->count();
    $recentFnbOrders = $session->fnbOrders->sortByDesc('id')->take(3);
@endphp

<div class="container-fluid px-0">
    {{-- Header Sesi & Salin Kode Invoice --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="nz-pc-rig-number">{{ $session->computer->pc_number ?? 'PC' }}</span>
                <span class="text-secondary">&mdash;</span>
                <span class="nz-mono fw-bold fs-5 text-info">{{ $session->invoice_code }}</span>
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1"
                    data-copy-invoice="{{ $session->invoice_code }}"
                    title="Salin Kode Invoice"
                >
                    <i class="bi bi-clipboard"></i>
                    <span>Salin Kode</span>
                </button>
                @if ($session->session_status === 'active')
                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 d-inline-flex align-items-center gap-2 px-2 py-1">
                        <span class="nz-led-dot is-cyan"></span>
                        <span>SESI AKTIF</span>
                    </span>
                @else
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                        <i class="bi bi-patch-check-fill me-1"></i> SELESAI / LUNAS
                    </span>
                @endif
            </div>
            <p class="text-secondary small mb-0">
                Kategori:
                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }} ms-1">{{ $session->computer->category->name ?? '-' }}</span>
                &bull; Ditangani oleh: <strong class="text-white">{{ $session->operator->name ?? '-' }}</strong>
            </p>
        </div>

        <a href="{{ route('billing.index') }}" class="btn btn-outline-secondary align-self-start align-self-md-center">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Arena Floor Map
        </a>
    </div>

    <div
        class="row g-4"
        id="session-detail-monitor"
        data-session-status="{{ $session->session_status }}"
        data-start-time="{{ $session->start_time->toIso8601String() }}"
        data-billing-type="{{ $session->billing_type }}"
        data-customer-type="{{ $session->member_id !== null ? 'member' : 'guest' }}"
        data-rate="{{ $session->computer->category->hourly_rate }}"
        data-member-rate="{{ $session->computer->category->member_hourly_rate ?? $session->computer->category->hourly_rate }}"
        data-hourly-rate="{{ $session->applied_hourly_rate }}"
        data-duration-minutes="{{ $session->duration_minutes ?? 0 }}"
        data-package-price="{{ $session->pc_total_cost }}"
        data-fnb-total="{{ $session->fnb_total_cost }}"
    >
        {{-- Kolom Kiri (7 Kolom): Station Chronometer & F&B Summary Trigger --}}
        <div class="col-lg-7">
            {{-- Kartu Station Chronometer & Info Sesi --}}
            <div class="nz-card mb-4">
                <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-stopwatch text-info"></i>
                        <span>Station Chronometer &amp; Informasi Sesi</span>
                    </h2>
                    @if ($session->member_id)
                        <span class="badge nz-badge-vip px-3 py-2">
                            <i class="bi bi-person-check-fill me-1"></i> PELANGGAN MEMBER
                        </span>
                    @else
                        <span class="badge bg-secondary px-3 py-2">
                            <i class="bi bi-person me-1"></i> PELANGGAN TAMU
                        </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    <div class="nz-hud-pit text-center mb-4">
                        @if ($session->session_status === 'active')
                            <div class="nz-mono text-secondary small text-uppercase fw-semibold mb-2">
                                {{ $session->billing_type === 'package' ? 'Sisa Waktu Paket' : 'Durasi Berjalan (Open Billing)' }}
                            </div>
                            <div class="mb-2">
                                <span id="detail-live-timer" class="badge bg-dark text-white nz-detail-timer">00:00:00</span>
                            </div>
                            <div class="small text-secondary">
                                Durasi berjalan saat ini: <strong id="detail-elapsed-minutes" class="text-white nz-mono">1 menit</strong>
                            </div>
                            @if ($session->billing_type === 'package')
                                <div class="nz-progress-track mt-3">
                                    <div id="detail-progress-bar" class="nz-progress-fill nz-w-100"></div>
                                </div>
                            @endif
                        @else
                            <div class="nz-mono text-secondary small text-uppercase fw-semibold mb-2">Durasi Final Sesi</div>
                            <div class="fs-2 fw-bold text-success nz-mono">{{ $session->duration_minutes ?? 0 }} Menit</div>
                            <div class="small text-secondary">Selesai pada {{ $session->end_time?->format('d M Y, H:i:s') ?? '-' }}</div>
                        @endif
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="nz-hud-pit h-100">
                                <div class="small text-secondary mb-1">Nama Pelanggan</div>
                                <div class="fw-bold text-white">{{ $session->customer_name }}</div>
                                @if ($session->member)
                                    <small class="text-info nz-mono">{{ $session->member->phone ?? $session->member->email }}</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="nz-hud-pit h-100">
                                <div class="small text-secondary mb-1">Mode Billing</div>
                                @if ($session->billing_type === 'package')
                                    <div class="fw-bold text-info">Paket &mdash; {{ $session->package->name ?? '-' }}</div>
                                    <small class="text-secondary">Durasi paket {{ $session->duration_minutes }} menit</small>
                                @else
                                    <div class="fw-bold text-warning">Open Billing (Per Jam)</div>
                                    <small class="text-secondary">Minimal 15 menit, pembulatan Rp 500</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="nz-hud-pit h-100">
                                <div class="small text-secondary mb-1">Waktu Mulai</div>
                                <div class="fw-bold text-white nz-mono">{{ $session->start_time->format('d M Y, H:i:s') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="nz-hud-pit h-100">
                                <div class="small text-secondary mb-1">Tarif Diterapkan</div>
                                <div class="fw-bold text-white nz-mono">Rp {{ number_format($session->applied_hourly_rate, 0, ',', '.') }} / jam</div>
                                <small class="{{ $session->member_id ? 'text-success' : 'text-secondary' }}">
                                    {{ $session->member_id ? 'Tarif Khusus Member' : 'Tarif Reguler' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kantin F&B Telemetry Summary Card --}}
            <div class="nz-card">
                <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-cup-hot text-warning"></i>
                        <span>Kantin F&amp;B Sesi Aktif</span>
                    </h2>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark">Pending: {{ $pendingOrdersCount }}</span>
                        <span class="badge bg-success">Delivered: {{ $deliveredOrdersCount }}</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-sm-6">
                            <div class="nz-hud-pit">
                                <div class="small text-secondary">Total Pesanan F&amp;B</div>
                                <div class="fs-5 fw-bold text-white nz-mono">{{ $session->fnbOrders->count() }} Item Pesanan</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="nz-hud-pit">
                                <div class="small text-secondary">Subtotal Kantin F&amp;B</div>
                                <div class="fs-5 fw-bold text-warning nz-mono">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($recentFnbOrders->isNotEmpty())
                        <div class="mb-3">
                            <div class="nz-mono small text-secondary text-uppercase mb-2">Ringkasan 3 Pesanan Terbaru</div>
                            <div class="d-flex flex-column gap-2">
                                @foreach ($recentFnbOrders as $recentOrder)
                                    <div class="nz-order-ticket {{ $recentOrder->order_status === 'delivered' ? 'is-delivered' : '' }} py-2 px-3">
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-white text-truncate">
                                                    {{ $recentOrder->fnbItem->name ?? 'Item Dihapus' }}
                                                    <span class="nz-mono text-info small ms-1">&times;{{ $recentOrder->quantity }}</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                <span class="badge {{ $recentOrder->order_status === 'delivered' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ $recentOrder->order_status === 'delivered' ? 'Delivered' : 'Pending' }}
                                                </span>
                                                <span class="fw-bold nz-mono text-white small">
                                                    Rp {{ number_format($recentOrder->subtotal, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="nz-hud-pit text-center text-secondary small mb-3">
                            Belum ada pesanan makanan atau minuman pada sesi ini.
                        </div>
                    @endif

                    <button
                        type="button"
                        class="btn nz-btn-cyber w-100 py-2 fw-bold"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#fnbOffcanvasDrawer"
                        aria-controls="fnbOffcanvasDrawer"
                    >
                        <i class="bi bi-cup-hot-fill me-1"></i>
                        <span>Buka Konsol Kantin F&amp;B</span>
                        @if ($pendingOrdersCount > 0)
                            <span class="badge bg-warning text-dark ms-2">{{ $pendingOrdersCount }} Pending</span>
                        @endif
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan (5 Kolom): Cashier Checkout & Cash Tender Calculator HUD --}}
        <div class="col-lg-5">
            <div class="nz-cashier-panel">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-cash-coin text-success"></i>
                        <span>Cashier Checkout HUD</span>
                    </h2>
                    <span class="nz-mono small text-secondary">{{ $session->invoice_code }}</span>
                </div>

                <div class="card-body p-4">
                    <div class="nz-hud-pit mb-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <div class="fw-semibold text-white">Biaya Penggunaan PC</div>
                                    <small class="text-secondary">{{ $session->billing_type === 'package' ? 'Harga Paket Tetap' : 'Argometer Real-time' }}</small>
                                </div>
                                <span class="fw-bold fs-6 nz-mono text-white" id="detail-pc-cost">Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <div class="fw-semibold text-white">Total Pesanan F&amp;B</div>
                                    <small class="text-secondary">{{ $session->fnbOrders->count() }} item pesanan</small>
                                </div>
                                <span class="fw-bold fs-6 nz-mono text-warning" id="detail-fnb-cost">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 pt-3 pb-0">
                                <span class="fw-bold fs-5 text-white">TOTAL TAGIHAN</span>
                                <span class="fw-bold fs-4 text-info nz-mono" id="detail-grand-total">Rp {{ number_format($session->grand_total, 0, ',', '.') }}</span>
                            </li>
                        </ul>
                    </div>

                    @if ($session->session_status === 'active')
                        {{-- Kalkulator Pembayaran Tunai --}}
                        <div id="cashTenderCalculator" class="nz-tender-box mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="nz-mono small fw-bold text-info text-uppercase">
                                    <i class="bi bi-calculator me-1"></i> Kalkulator Pembayaran Tunai
                                </span>
                                <span class="small text-secondary">Simulasi Kembalian</span>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button type="button" class="nz-preset-chip" data-cash-exact>Uang Pas</button>
                                <button type="button" class="nz-preset-chip" data-cash-preset="20000">Rp 20.000</button>
                                <button type="button" class="nz-preset-chip" data-cash-preset="50000">Rp 50.000</button>
                                <button type="button" class="nz-preset-chip" data-cash-preset="100000">Rp 100.000</button>
                            </div>

                            <div class="mb-3">
                                <label for="cashReceivedInput" class="form-label small fw-semibold text-secondary">Uang Tunai Diterima</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        id="cashReceivedInput"
                                        class="form-control nz-mono"
                                        min="0"
                                        step="500"
                                        placeholder="0"
                                    >
                                </div>
                            </div>

                            <div class="nz-hud-pit d-flex justify-content-between align-items-center">
                                <span class="small text-secondary">Status Kembalian</span>
                                <span id="cashChangeOutput" class="nz-change-readout">Masukkan nominal</span>
                            </div>
                        </div>

                        <div class="alert alert-warning small mb-3">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Setelah checkout dikonfirmasi, sesi akan ditutup, pembayaran ditandai <strong>Lunas</strong>, dan status PC kembali <strong>Tersedia</strong>.
                        </div>

                        <form
                            id="checkout-billing-form"
                            action="{{ route('billing.checkout', $session->id) }}"
                            method="POST"
                            data-confirm-message="Konfirmasi checkout dan selesaikan tagihan untuk {{ $session->customer_name }}?"
                        >
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="bi bi-check2-circle me-1"></i> Checkout &amp; Tandai Lunas
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success mb-3 text-center">
                            <i class="bi bi-patch-check-fill me-1"></i>
                            Transaksi telah selesai dan dibayar lunas pada {{ $session->end_time?->format('d M Y, H:i') }}.
                        </div>
                        <a href="{{ route('billing.receipt', $session->id) }}" class="btn nz-btn-cyber btn-lg w-100 fw-bold">
                            <i class="bi bi-printer me-1"></i> Cetak Struk / Nota
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bootstrap Offcanvas Slide-Over Drawer: Konsol Kantin F&B --}}
<div class="offcanvas offcanvas-end nz-offcanvas" tabindex="-1" id="fnbOffcanvasDrawer" aria-labelledby="fnbOffcanvasLabel">
    <div class="offcanvas-header nz-offcanvas-header py-3 px-4">
        <div>
            <div class="nz-mono small text-info">ARENA CANTEEN DISPATCH</div>
            <h5 class="offcanvas-title fw-bold text-white mb-0" id="fnbOffcanvasLabel">
                <i class="bi bi-cup-hot-fill text-warning me-2"></i>Konsol Kantin F&amp;B &mdash; {{ $session->computer->pc_number ?? 'PC' }}
            </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-4">
        @include('billing.partials.fnb-panel', ['session' => $session, 'fnbItems' => $fnbItems])
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/billing-detail.js') }}"></script>
@endpush
