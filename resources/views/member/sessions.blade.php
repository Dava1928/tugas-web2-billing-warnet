@extends('layouts.app')

@section('title', 'Riwayat Bermain')
@section('page-title', 'Riwayat Sesi & Transaksi Member')

@section('content')
    {{-- 3 Kartu Ringkasan Aktivitas Member --}}
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Sesi Bermain</div>
                        <div class="h3 fw-bold mb-0 text-primary">{{ number_format($totalSessions, 0, ',', '.') }}</div>
                        <small class="text-muted">riwayat kunjungan Anda</small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-controller"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Durasi Bermain</div>
                        <div class="h4 fw-bold mb-0 text-info">
                            {{ intdiv($totalCompletedMinutes, 60) }} Jam {{ $totalCompletedMinutes % 60 }} Menit
                        </div>
                        <small class="text-muted">dari sesi yang telah selesai</small>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Pengeluaran</div>
                        <div class="h4 fw-bold mb-0 text-success">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
                        <small class="text-muted">akumulasi transaksi lunas</small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Sesi Bermain --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-journal-text text-primary"></i>
                    <span>Daftar Riwayat Sesi Bermain</span>
                </h2>
                <small class="text-muted">Catatan seluruh sesi billing dan pesanan F&amp;B pada akun member Anda.</small>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">
                {{ $totalSessions }} Sesi
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Invoice &amp; Mode</th>
                            <th>Unit PC</th>
                            <th>Waktu Mulai &ndash; Selesai</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-end">Rincian Biaya</th>
                            <th class="text-end">Total Bayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold font-monospace small">{{ $session->invoice_code }}</div>
                                    @if($session->billing_type === 'package')
                                        <span class="badge bg-info text-dark">Paket: {{ $session->package->name ?? '-' }}</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Open Billing</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $session->computer->pc_number ?? '-' }}</div>
                                    <small class="text-muted">{{ $session->computer->category->name ?? '-' }}</small>
                                </td>
                                <td class="small">
                                    <div>Mulai: <strong>{{ $session->start_time?->format('d M Y, H:i') ?? '-' }}</strong></div>
                                    <div class="text-muted">
                                        Selesai: {{ $session->end_time ? $session->end_time->format('d M Y, H:i') : 'Sedang berjalan' }}
                                    </div>
                                </td>
                                <td class="text-center small fw-semibold">
                                    @if($session->session_status === 'completed')
                                        {{ $session->duration_minutes ?? 0 }} mnt
                                    @else
                                        <span class="text-muted">Berjalan</span>
                                    @endif
                                </td>
                                <td class="text-end small">
                                    <div>PC: Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</div>
                                    <div class="text-muted">
                                        F&amp;B ({{ $session->fnbOrders->count() }} item): Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($session->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        @if($session->session_status === 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-primary">Aktif</span>
                                        @endif

                                        @if($session->payment_status === 'paid')
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Lunas</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Belum Lunas</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center pe-4">
                                    @if($session->session_status === 'completed')
                                        <a href="{{ route('billing.receipt', $session->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-receipt me-1"></i> Lihat Nota
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-controller fs-2 d-block mb-2"></i>
                                    Anda belum memiliki riwayat sesi bermain.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sessions->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $sessions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
