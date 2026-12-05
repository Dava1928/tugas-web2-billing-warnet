@extends('layouts.app')

@section('title', 'Financial Revenue & Audit Console')
@section('page-title', 'Financial Revenue & Audit Console')

@section('content')
    <div id="financial-report-page">
    @php
        $totalCompBase = $totalPcRevenue + $totalFnbRevenue;
        $pcPercentExact = $totalCompBase > 0 ? round(($totalPcRevenue / $totalCompBase) * 100, 1) : 0;
        $fnbPercentExact = $totalCompBase > 0 ? round(100 - $pcPercentExact, 1) : 0;
        $pcWidthStep = $totalCompBase > 0 ? (int) (round($pcPercentExact / 5) * 5) : 0;
        $fnbWidthStep = $totalCompBase > 0 ? (100 - $pcWidthStep) : 0;
    @endphp

    {{-- Header Cetak (Hanya tampil saat print) --}}
    <div class="d-none d-print-block text-center border-bottom pb-3 mb-4">
        <h2 class="h4 fw-bold mb-1">NETZONE BILLING &mdash; LAPORAN KEUANGAN &amp; AUDIT</h2>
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

    {{-- Header Console & Tombol Cetak --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 d-print-none">
        <div>
            <div class="nz-auth-kicker mb-1">REVENUE AUDIT &amp; TELEMETRY</div>
            <h2 class="h4 fw-bold text-white mb-1">Financial Revenue &amp; Audit Console</h2>
            <p class="text-secondary small mb-0">
                Analitik pendapatan billing PC &amp; kantin F&amp;B beserta audit detail seluruh transaksi lunas.
            </p>
        </div>
        <button type="button" class="btn nz-btn-cyber px-4 py-2 fw-semibold align-self-start align-self-md-center" data-action="print">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>

    {{-- Toolbar Filter Periode (Tersembunyi saat dicetak) --}}
    <div class="nz-card p-4 mb-4 d-print-none">
        @if($errors->any())
            <div class="alert alert-danger py-2 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3 pb-3 border-bottom border-secondary border-opacity-25">
            <span class="nz-mono small text-secondary me-1">PRESET CEPAT:</span>
            <button type="button" class="nz-date-preset" data-date-preset="today">Hari Ini</button>
            <button type="button" class="nz-date-preset" data-date-preset="7days">7 Hari Terakhir</button>
            <button type="button" class="nz-date-preset" data-date-preset="month">Bulan Ini</button>
            <button type="button" class="nz-date-preset" data-date-preset="last_month">Bulan Lalu</button>
        </div>

        <form action="{{ route('reports.financial') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-sm-6 col-md-3">
                <label for="start_date" class="form-label fw-semibold small text-secondary">Dari Tanggal</label>
                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="{{ old('start_date', $startDate) }}"
                    class="form-control nz-mono @error('start_date') is-invalid @enderror"
                >
            </div>

            <div class="col-sm-6 col-md-3">
                <label for="end_date" class="form-label fw-semibold small text-secondary">Sampai Tanggal</label>
                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    value="{{ old('end_date', $endDate) }}"
                    class="form-control nz-mono @error('end_date') is-invalid @enderror"
                >
            </div>

            <div class="col-sm-6 col-md-3">
                <label for="billing_type" class="form-label fw-semibold small text-secondary">Mode Billing</label>
                <select name="billing_type" id="billing_type" class="form-select @error('billing_type') is-invalid @enderror">
                    <option value="all" {{ $billingType === 'all' ? 'selected' : '' }}>Semua Mode</option>
                    <option value="package" {{ $billingType === 'package' ? 'selected' : '' }}>Paket</option>
                    <option value="open" {{ $billingType === 'open' ? 'selected' : '' }}>Open Billing</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-3 d-flex flex-wrap gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary px-3 d-flex align-items-center gap-1">
                    <i class="bi bi-funnel"></i> Terapkan Filter
                </button>
                <a href="{{ route('reports.financial') }}" class="btn btn-outline-secondary px-3 d-flex align-items-center gap-1">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    {{-- 4 Kartu KPI Pendapatan --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Total Transaksi Lunas</div>
                        <div class="nz-kpi-value">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
                        <div class="nz-kpi-meta">sesi selesai &amp; terbayar</div>
                    </div>
                    <div class="nz-kpi-icon is-amber">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Pendapatan Billing PC</div>
                        <div class="nz-kpi-value text-info">Rp {{ number_format($totalPcRevenue, 0, ',', '.') }}</div>
                        <div class="nz-kpi-meta">sewa rig komputer</div>
                    </div>
                    <div class="nz-kpi-icon is-cyan">
                        <i class="bi bi-pc-display"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Pendapatan Kantin F&amp;B</div>
                        <div class="nz-kpi-value">Rp {{ number_format($totalFnbRevenue, 0, ',', '.') }}</div>
                        <div class="nz-kpi-meta">makanan, minuman &amp; snack</div>
                    </div>
                    <div class="nz-kpi-icon is-violet">
                        <i class="bi bi-cup-hot"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="nz-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="nz-kpi-label mb-1">Total Omzet Bersih</div>
                        <div class="nz-kpi-value text-success">Rp {{ number_format($totalGrandRevenue, 0, ',', '.') }}</div>
                        <div class="nz-kpi-meta">akumulasi PC + F&amp;B</div>
                    </div>
                    <div class="nz-kpi-icon is-emerald">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Revenue Composition Ratio Widget --}}
    <div class="nz-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold text-white mb-0">Komposisi Sumber Pendapatan (Billing PC vs Kantin F&amp;B)</h2>
                <small class="text-secondary">Proporsi kontribusi omzet pada periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}.</small>
            </div>
            <span class="nz-mono small text-info fw-semibold">
                Total: Rp {{ number_format($totalGrandRevenue, 0, ',', '.') }}
            </span>
        </div>

        <div class="nz-split-bar mb-3">
            <div class="nz-split-segment is-pc-segment nz-w-{{ $pcWidthStep }}" title="Billing PC {{ $pcPercentExact }}%"></div>
            <div class="nz-split-segment is-fnb-segment nz-w-{{ $fnbWidthStep }}" title="Kantin F&B {{ $fnbPercentExact }}%"></div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="nz-hud-pit d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="nz-led-dot is-cyan"></span>
                        <div>
                            <div class="small fw-semibold text-white">Billing PC</div>
                            <small class="nz-mono text-info">{{ $pcPercentExact }}% kontribusi</small>
                        </div>
                    </div>
                    <div class="fw-bold nz-mono text-white">Rp {{ number_format($totalPcRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="nz-hud-pit d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="nz-led-dot is-violet"></span>
                        <div>
                            <div class="small fw-semibold text-white">Kantin F&amp;B</div>
                            <small class="nz-mono text-secondary">{{ $fnbPercentExact }}% kontribusi</small>
                        </div>
                    </div>
                    <div class="fw-bold nz-mono text-white">Rp {{ number_format($totalFnbRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Audit Transaksi Lunas --}}
    <div class="nz-card overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-graph-up-arrow text-success"></i>
                    <span>Tabel Audit Transaksi Lunas</span>
                </h2>
                <small class="text-secondary">
                    Menampilkan transaksi lunas periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}.
                </small>
            </div>
            <span class="nz-count-badge">{{ $totalTransactions }} Transaksi</span>
        </div>

        <div class="table-responsive nz-table-console" id="financial-report-table-wrapper">
            <table class="table table-hover align-middle" id="financial-report-table">
                <thead>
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
                            <td class="ps-4 fw-bold nz-mono small text-info">{{ $session->invoice_code }}</td>
                            <td class="small nz-mono">
                                <div class="text-white">{{ $session->end_time?->format('d M Y') ?? '-' }}</div>
                                <span class="text-secondary">{{ $session->end_time?->format('H:i:s') ?? '-' }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold nz-mono text-white">{{ $session->computer->pc_number ?? '-' }}</div>
                                <small class="text-secondary">{{ $session->computer->category->name ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold text-white">{{ $session->customer_name }}</div>
                                @if($session->member_id)
                                    <span class="badge nz-badge-vip">MEMBER</span>
                                @else
                                    <span class="badge bg-secondary">TAMU</span>
                                @endif
                            </td>
                            <td>
                                @if($session->billing_type === 'package')
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">Paket</span>
                                    <div class="small text-secondary">{{ $session->package->name ?? '-' }}</div>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Open Billing</span>
                                @endif
                            </td>
                            <td class="text-center small fw-semibold nz-mono">{{ $session->duration_minutes ?? 0 }} mnt</td>
                            <td class="text-end small nz-mono">Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</td>
                            <td class="text-end small nz-mono">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold nz-mono text-success">Rp {{ number_format($session->grand_total, 0, ',', '.') }}</td>
                            <td class="small text-secondary">{{ $session->operator->name ?? '-' }}</td>
                            <td class="text-center pe-4 d-print-none">
                                <div class="nz-action-group">
                                    <a href="{{ route('billing.show', $session->id) }}" class="btn btn-outline-info btn-sm" title="Detail Sesi">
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
                            <td colspan="11" class="text-center py-5 text-secondary">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada transaksi lunas pada periode dan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sessions->hasPages())
            <div class="card-footer py-3 px-4 d-print-none">
                {{ $sessions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/print-helper.js') }}"></script>
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
