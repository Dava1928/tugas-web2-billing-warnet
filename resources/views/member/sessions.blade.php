@extends('layouts.app')

@section('title', 'Riwayat Bermain')
@section('page-title', 'Riwayat Sesi & Transaksi Member')

@section('content')
    {{-- 3 Kartu KPI Aktivitas Member --}}
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Total Sesi Bermain</div>
                        <div class="nz-kpi-value text-info">{{ number_format($totalSessions, 0, ',', '.') }}</div>
                        <div class="nz-kpi-meta">riwayat kunjungan Anda</div>
                    </div>
                    <div class="nz-kpi-icon is-cyan">
                        <i class="bi bi-controller"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Akumulasi Waktu Bermain</div>
                        <div class="nz-kpi-value text-white">
                            {{ intdiv($totalCompletedMinutes, 60) }}j {{ $totalCompletedMinutes % 60 }}m
                        </div>
                        <div class="nz-kpi-meta">dari sesi yang telah selesai</div>
                    </div>
                    <div class="nz-kpi-icon is-violet">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Total Pengeluaran Lunas</div>
                        <div class="nz-kpi-value text-success">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
                        <div class="nz-kpi-meta">akumulasi transaksi arena</div>
                    </div>
                    <div class="nz-kpi-icon is-emerald">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Match & Billing --}}
    <div class="nz-card overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-journal-text text-info"></i>
                    <span>Daftar Riwayat Match &amp; Billing</span>
                </h2>
                <small class="text-secondary">Catatan lengkap seluruh sesi PC, item kantin F&amp;B, dan nota pembayaran digital Anda.</small>
            </div>
            <span class="nz-count-badge" data-table-count>{{ $sessions->count() }} sesi</span>
        </div>

        <div class="nz-console-toolbar">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="nz-filter-pill is-active" data-table-filter="all">Semua Sesi</button>
                <button type="button" class="nz-filter-pill" data-table-filter="package">Paket Billing</button>
                <button type="button" class="nz-filter-pill" data-table-filter="open">Open Billing</button>
            </div>

            <div class="nz-input-group nz-console-search">
                <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                <input
                    type="text"
                    class="form-control"
                    placeholder="Cari invoice, nomor PC, atau menu F&B..."
                    data-table-search
                >
            </div>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Kode Invoice &amp; Mode</th>
                        <th>Unit PC</th>
                        <th>Waktu Mulai &ndash; Selesai</th>
                        <th class="text-center">Durasi</th>
                        <th>Rincian Biaya &amp; F&amp;B</th>
                        <th class="text-end">Grand Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        @php
                            $fnbNames = $session->fnbOrders
                                ->map(fn ($order) => $order->fnbItem->name ?? '')
                                ->filter()
                                ->implode(' ');
                            $isVip = str_contains(strtolower($session->computer->category->name ?? ''), 'vip');
                            $searchHaystack = strtolower(
                                $session->invoice_code . ' ' .
                                ($session->computer->pc_number ?? '') . ' ' .
                                ($session->computer->category->name ?? '') . ' ' .
                                ($session->package->name ?? '') . ' ' .
                                $fnbNames
                            );
                        @endphp
                        <tr
                            data-console-row
                            data-filter-value="{{ $session->billing_type }}"
                            data-search-text="{{ $searchHaystack }}"
                        >
                            <td class="ps-4">
                                <div class="fw-bold nz-mono small text-info">{{ $session->invoice_code }}</div>
                                @if($session->billing_type === 'package')
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 mt-1">
                                        Paket: {{ $session->package->name ?? '-' }}
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 mt-1">
                                        Open Billing
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold nz-mono text-white">{{ $session->computer->pc_number ?? '-' }}</div>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }} mt-1">
                                    {{ $session->computer->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="small nz-mono">
                                <div class="text-white">Mulai: {{ $session->start_time?->format('d M Y, H:i') ?? '-' }}</div>
                                <div class="text-secondary">
                                    Selesai: {{ $session->end_time ? $session->end_time->format('d M Y, H:i') : 'Sedang berjalan' }}
                                </div>
                            </td>
                            <td class="text-center small fw-semibold nz-mono">
                                @if($session->session_status === 'completed')
                                    {{ $session->duration_minutes ?? 0 }} mnt
                                @else
                                    <span class="text-info">Berjalan</span>
                                @endif
                            </td>
                            <td class="small">
                                <div class="nz-mono text-white">PC: Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</div>
                                <div class="nz-mono text-warning">
                                    F&amp;B: Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}
                                </div>
                                @if($session->fnbOrders->isNotEmpty())
                                    <div class="text-secondary mt-1">
                                        @foreach($session->fnbOrders->take(2) as $order)
                                            <span class="badge bg-secondary bg-opacity-25 text-secondary border border-secondary border-opacity-25">
                                                {{ $order->fnbItem->name ?? 'F&B' }} &times;{{ $order->quantity }}
                                            </span>
                                        @endforeach
                                        @if($session->fnbOrders->count() > 2)
                                            <span class="small text-secondary">+{{ $session->fnbOrders->count() - 2 }} lainnya</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="text-end fw-bold nz-mono text-success">
                                Rp {{ number_format($session->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <div class="d-flex flex-column align-items-center gap-1">
                                    @if($session->session_status === 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-info text-dark">Aktif</span>
                                    @endif

                                    @if($session->payment_status === 'paid')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Lunas</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Belum Lunas</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                @if($session->session_status === 'completed')
                                    <a href="{{ route('billing.receipt', $session->id) }}" class="btn btn-sm nz-btn-cyber">
                                        <i class="bi bi-receipt me-1"></i> Lihat Nota
                                    </a>
                                @else
                                    <span class="text-secondary small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <i class="bi bi-controller fs-2 d-block mb-2"></i>
                                Anda belum memiliki riwayat sesi bermain.
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="8" class="text-center py-4 text-secondary">
                            Tidak ada sesi bermain yang cocok dengan filter atau kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($sessions->hasPages())
            <div class="card-footer py-3 px-4">
                {{ $sessions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/member-lobby.js') }}"></script>
@endpush
