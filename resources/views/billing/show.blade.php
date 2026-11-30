@extends('layouts.app')

@section('title', 'Detail Sesi Billing - ' . $session->invoice_code)

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold mb-0">{{ $session->computer->pc_number ?? 'PC' }} — {{ $session->invoice_code }}</h4>
                <span class="badge {{ $session->session_status === 'active' ? 'bg-primary' : 'bg-success' }}">{{ $session->session_status === 'active' ? 'SESI AKTIF' : 'SELESAI / LUNAS' }}</span>
            </div>
            <p class="text-muted mb-0">Kategori: <strong>{{ $session->computer->category->name ?? '-' }}</strong> &bull; Ditangani oleh: <strong>{{ $session->operator->name ?? '-' }}</strong></p>
        </div>
        <a href="{{ route('billing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali ke Monitor PC</a>
    </div>

    <div class="row g-4" id="session-detail-monitor"
        data-session-status="{{ $session->session_status }}" data-start-time="{{ $session->start_time->toIso8601String() }}"
        data-billing-type="{{ $session->billing_type }}" data-hourly-rate="{{ $session->applied_hourly_rate }}"
        data-duration-minutes="{{ $session->duration_minutes ?? 0 }}" data-package-price="{{ $session->pc_total_cost }}"
        data-fnb-total="{{ $session->fnb_total_cost }}">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-stopwatch me-2 text-primary"></i>Informasi Sesi &amp; Argometer Billing</h5>
                    @if ($session->member_id)
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2"><i class="bi bi-person-check-fill me-1"></i> PELANGGAN MEMBER</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-3 py-2"><i class="bi bi-person me-1"></i> PELANGGAN TAMU</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="bg-light border rounded p-4 text-center mb-4">
                        @if ($session->session_status === 'active')
                            <div class="text-muted small text-uppercase fw-semibold mb-2">{{ $session->billing_type === 'package' ? 'Sisa Waktu Paket' : 'Durasi Berjalan (Open Billing)' }}</div>
                            <div class="mb-2"><span id="detail-live-timer" class="badge bg-dark text-white fs-2 font-monospace px-4 py-2">00:00:00</span></div>
                            <div class="small text-muted">Durasi berjalan saat ini: <strong id="detail-elapsed-minutes">1 menit</strong></div>
                        @else
                            <div class="text-muted small text-uppercase fw-semibold mb-2">Durasi Final Sesi</div>
                            <div class="fs-2 fw-bold text-success">{{ $session->duration_minutes ?? 0 }} Menit</div>
                            <div class="small text-muted">Selesai pada {{ $session->end_time?->format('d M Y, H:i:s') ?? '-' }}</div>
                        @endif
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6"><div class="border rounded p-3 h-100"><div class="small text-muted">Nama Pelanggan</div><div class="fw-bold">{{ $session->customer_name }}</div>@if ($session->member)<small class="text-muted">{{ $session->member->phone ?? $session->member->email }}</small>@endif</div></div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 h-100">
                                <div class="small text-muted">Mode Billing</div>
                                @if ($session->billing_type === 'package')
                                    <div class="fw-bold text-info-emphasis">Paket — {{ $session->package->name ?? '-' }}</div><small class="text-muted">Durasi {{ $session->duration_minutes }} menit</small>
                                @else
                                    <div class="fw-bold text-warning-emphasis">Open Billing (Per Jam)</div><small class="text-muted">Minimal tagihan 15 menit, dibulatkan Rp 500</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6"><div class="border rounded p-3 h-100"><div class="small text-muted">Waktu Mulai</div><div class="fw-bold">{{ $session->start_time->format('d M Y, H:i:s') }}</div></div></div>
                        <div class="col-sm-6"><div class="border rounded p-3 h-100"><div class="small text-muted">Tarif Diterapkan</div><div class="fw-bold">Rp {{ number_format($session->applied_hourly_rate, 0, ',', '.') }} / jam</div><small class="text-muted">{{ $session->member_id ? 'Tarif Khusus Member' : 'Tarif Reguler' }}</small></div></div>
                    </div>
                </div>
            </div>
            @include('billing.partials.fnb-panel', ['session' => $session])
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="fw-bold mb-0"><i class="bi bi-cash-coin me-2 text-success"></i>Ringkasan Tagihan Kasir</h5></div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0"><div><div class="fw-semibold">Biaya Penggunaan PC</div><small class="text-muted">{{ $session->billing_type === 'package' ? 'Harga Paket Tetap' : 'Argometer Real-time' }}</small></div><span class="fw-bold fs-6" id="detail-pc-cost">Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</span></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0"><div><div class="fw-semibold">Total Pesanan F&amp;B</div><small class="text-muted">{{ $session->fnbOrders->count() }} item pesanan</small></div><span class="fw-bold fs-6" id="detail-fnb-cost">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-light rounded px-3 py-3 mt-2 border"><span class="fw-bold fs-5">Total Tagihan</span><span class="fw-bold fs-4 text-primary" id="detail-grand-total">Rp {{ number_format($session->grand_total, 0, ',', '.') }}</span></li>
                    </ul>
                    @if ($session->session_status === 'active')
                        <div class="alert alert-warning small mb-3"><i class="bi bi-exclamation-triangle me-1"></i> Setelah checkout dikonfirmasi, sesi akan ditutup, pembayaran ditandai <strong>Lunas</strong>, dan status PC kembali <strong>Tersedia</strong>.</div>
                        <form id="checkout-billing-form" action="{{ route('billing.checkout', $session->id) }}" method="POST" data-confirm-message="Konfirmasi checkout dan selesaikan tagihan untuk {{ $session->customer_name }}?">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold"><i class="bi bi-check2-circle me-1"></i> Checkout &amp; Tandai Lunas</button>
                        </form>
                    @else
                        <div class="alert alert-success mb-3 text-center"><i class="bi bi-patch-check-fill me-1"></i> Transaksi telah selesai dan dibayar lunas pada {{ $session->end_time?->format('d M Y, H:i') }}.</div>
                        <a href="{{ route('billing.receipt', $session->id) }}" class="btn btn-primary btn-lg w-100 fw-bold">
                            <i class="bi bi-printer me-1"></i> Cetak Struk / Nota
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/billing-detail.js') }}"></script>
@endpush
