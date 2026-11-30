@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan Warnet')

@section('content')
    {{-- Header Cetak (Hanya tampil saat print) --}}
    <div class="d-none d-print-block text-center border-bottom pb-3 mb-4">
        <h2 class="h4 fw-bold mb-1">NETZONE BILLING &mdash; LAPORAN KEUANGAN</h2>
        <p class="text-muted small mb-0">
            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            &bull; Mode Billing:
            @if($billingType === 'open')
                Open Billing
            @elseif($billingType === 'package')
                Paket
            @else
                Semua Mode
            @endif
        </p>
    </div>

    {{-- Form Filter Periode (Tersembunyi saat dicetak) --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4 d-print-none">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reports.financial') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label for="start_date" class="form-label fw-semibold small text-muted">Dari Tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        value="{{ old('start_date', $startDate) }}"
                        class="form-control @error('start_date') is-invalid @enderror"
                    >
                </div>

                <div class="col-sm-6 col-md-3">
                    <label for="end_date" class="form-label fw-semibold small text-muted">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        value="{{ old('end_date', $endDate) }}"
                        class="form-control @error('end_date') is-invalid @enderror"
                    >
                </div>

                <div class="col-sm-6 col-md-2">
                    <label for="billing_type" class="form-label fw-semibold small text-muted">Mode Billing</label>
                    <select name="billing_type" id="billing_type" class="form-select @error('billing_type') is-invalid @enderror">
                        <option value="all" {{ $billingType === 'all' ? 'selected' : '' }}>Semua Mode</option>
                        <option value="package" {{ $billingType === 'package' ? 'selected' : '' }}>Paket</option>
                        <option value="open" {{ $billingType === 'open' ? 'selected' : '' }}>Open Billing</option>
                    </select>
                </div>

                <div class="col-sm-6 col-md-4 d-flex flex-wrap gap-2 justify-content-md-end">
                    <button type="submit" class="btn btn-primary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('reports.financial') }}" class="btn btn-outline-secondary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                    <button type="button" class="btn btn-success px-3 d-flex align-items-center gap-1" data-action="print-page">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan Statistik --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Transaksi</div>
                        <div class="h3 fw-bold mb-0 text-dark">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
                        <small class="text-muted">sesi selesai &amp; lunas</small>
                    </div>
                    <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Pendapatan Billing PC</div>
                        <div class="h4 fw-bold mb-0 text-primary">Rp {{ number_format($totalPcRevenue, 0, ',', '.') }}</div>
                        <small class="text-muted">sewa unit komputer</small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-pc-display"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Pendapatan Kantin F&amp;B</div>
                        <div class="h4 fw-bold mb-0 text-warning">Rp {{ number_format($totalFnbRevenue, 0, ',', '.') }}</div>
                        <small class="text-muted">makanan, minuman, snack</small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-cup-hot"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Omzet Keseluruhan</div>
                        <div class="h4 fw-bold mb-0 text-success">Rp {{ number_format($totalGrandRevenue, 0, ',', '.') }}</div>
                        <small class="text-muted">PC + Kantin F&amp;B</small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Rincian Transaksi Lunas --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-graph-up-arrow text-success"></i>
                    <span>Rincian Transaksi Lunas</span>
                </h2>
                <small class="text-muted">
                    Menampilkan transaksi lunas periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}.
                </small>
            </div>
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                {{ $totalTransactions }} Transaksi
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Kode Invoice</th>
                            <th>Waktu Selesai</th>
                            <th>Unit PC</th>
                            <th>Pelanggan</th>
                            <th>Mode Billing</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-end">Biaya PC</th>
                            <th class="text-end">Biaya F&amp;B</th>
                            <th class="text-end">Grand Total</th>
                            <th>Operator</th>
                            <th class="text-center pe-4 d-print-none">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td class="ps-4 fw-bold font-monospace small">{{ $session->invoice_code }}</td>
                                <td class="small">
                                    <div>{{ $session->end_time?->format('d M Y') ?? '-' }}</div>
                                    <span class="text-muted">{{ $session->end_time?->format('H:i:s') ?? '-' }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $session->computer->pc_number ?? '-' }}</div>
                                    <small class="text-muted">{{ $session->computer->category->name ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $session->customer_name }}</div>
                                    @if($session->member_id)
                                        <span class="badge bg-success">MEMBER</span>
                                    @else
                                        <span class="badge bg-secondary">TAMU</span>
                                    @endif
                                </td>
                                <td>
                                    @if($session->billing_type === 'package')
                                        <span class="badge bg-info text-dark">Paket</span>
                                        <div class="small text-muted">{{ $session->package->name ?? '-' }}</div>
                                    @else
                                        <span class="badge bg-warning text-dark">Open Billing</span>
                                    @endif
                                </td>
                                <td class="text-center small fw-semibold">{{ $session->duration_minutes ?? 0 }} mnt</td>
                                <td class="text-end small">Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</td>
                                <td class="text-end small">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success">Rp {{ number_format($session->grand_total, 0, ',', '.') }}</td>
                                <td class="small">{{ $session->operator->name ?? '-' }}</td>
                                <td class="text-center pe-4 d-print-none">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('billing.show', $session->id) }}" class="btn btn-outline-primary btn-sm" title="Detail Sesi">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('billing.receipt', $session->id) }}" class="btn btn-outline-success btn-sm" title="Cetak Nota">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Tidak ada transaksi lunas pada periode dan filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sessions->hasPages())
            <div class="card-footer bg-white py-3 d-print-none">
                {{ $sessions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/print-helper.js') }}"></script>
@endpush
