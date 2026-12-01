@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', auth()->user()->role === 'member' ? 'Portal Member NETZONE' : 'Executive Arena Telemetry')

@section('content')
    @if(auth()->user()->role === 'member')
        <!-- Portal Member -->
        <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
            <div class="col">
                <div class="nz-kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="nz-kpi-label mb-1">PC Tersedia Saat Ini</div>
                            <div class="nz-kpi-value text-success">{{ $availableComputers }}</div>
                            <div class="nz-kpi-meta">dari {{ $totalComputers }} unit PC arena</div>
                        </div>
                        <div class="nz-kpi-icon is-emerald">
                            <i class="bi bi-pc-display"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="nz-kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="nz-kpi-label mb-1">Total Sesi Bermain</div>
                            <div class="nz-kpi-value text-info">{{ $myTotalSessions }}</div>
                            <div class="nz-kpi-meta">riwayat kunjungan terdaftar</div>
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
                            <div class="nz-kpi-label mb-1">Total Durasi Bermain</div>
                            <div class="nz-kpi-value text-white">
                                {{ intdiv($myTotalMinutes, 60) }}j {{ $myTotalMinutes % 60 }}m
                            </div>
                            <div class="nz-kpi-meta">akumulasi waktu billing selesai</div>
                        </div>
                        <div class="nz-kpi-icon is-violet">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Keuntungan Tarif Member -->
        <div class="nz-card mb-4 overflow-hidden">
            <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-stars text-warning fs-5"></i>
                    <h2 class="h6 fw-bold text-white mb-0">Daftar Tarif Khusus Member Anda</h2>
                </div>
                <span class="badge nz-badge-vip px-3 py-2">Status Member Aktif</span>
            </div>
            <div class="table-responsive nz-table-console">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Kategori PC</th>
                            <th>Tarif Reguler / Jam</th>
                            <th>Tarif Khusus Member / Jam</th>
                            <th class="pe-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            @php
                                $effectiveRate = $category->member_hourly_rate ?? $category->hourly_rate;
                                $discount = $category->hourly_rate - $effectiveRate;
                                $isVipCategory = str_contains(strtolower($category->name), 'vip');
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <span class="badge {{ $isVipCategory ? 'nz-badge-vip' : 'bg-secondary' }} px-3 py-2">
                                        {{ $category->name }}
                                    </span>
                                </td>
                                <td class="nz-mono text-secondary {{ $discount > 0 ? 'text-decoration-line-through' : '' }}">
                                    Rp {{ number_format($category->hourly_rate, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="fw-bold nz-mono text-success">
                                        Rp {{ number_format($effectiveRate, 0, ',', '.') }}
                                    </span>
                                    @if($discount > 0)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 ms-1">
                                            Hemat Rp {{ number_format($discount, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-secondary small pe-4">
                                    <div class="nz-spec-text">{{ $category->description ?? '-' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-secondary">Belum ada kategori PC.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Status Ketersediaan Unit PC untuk Member -->
        <div class="nz-card mb-4 overflow-hidden">
            <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-display-fill text-info fs-5"></i>
                    <h2 class="h6 fw-bold text-white mb-0">Ketersediaan Unit PC Saat Ini</h2>
                </div>
                <span class="nz-count-badge">{{ $availableComputers }} Tersedia / {{ $totalComputers }} Unit</span>
            </div>
            <div class="table-responsive nz-table-console">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4 nz-col-no">#</th>
                            <th>Nomor PC</th>
                            <th>Kategori</th>
                            <th>Spesifikasi</th>
                            <th class="nz-col-price">Tarif Member / Jam</th>
                            <th class="text-center pe-4 nz-col-status">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($computers as $index => $computer)
                            @php
                                $memberRate = $computer->category->member_hourly_rate ?? $computer->category->hourly_rate ?? 0;
                                $isVip = str_contains(strtolower($computer->category->name ?? ''), 'vip');
                            @endphp
                            <tr>
                                <td class="ps-4 nz-mono text-secondary">{{ $index + 1 }}</td>
                                <td class="fw-bold nz-mono text-white">{{ $computer->pc_number }}</td>
                                <td>
                                    <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }}">
                                        {{ $computer->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="nz-spec-text">{{ $computer->specs ?? '-' }}</div>
                                </td>
                                <td class="fw-semibold nz-mono text-success">
                                    Rp {{ number_format($memberRate, 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-4">
                                    @if($computer->status === 'available')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                            <span class="nz-led-dot is-emerald"></span> Tersedia
                                        </span>
                                    @elseif($computer->status === 'in_use')
                                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                            <span class="nz-led-dot is-cyan"></span> Digunakan
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                            <span class="nz-led-dot is-amber"></span> Maintenance
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">Belum ada data unit PC.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5 Riwayat Sesi Terakhir Member -->
        <div class="nz-card overflow-hidden">
            <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-info fs-5"></i>
                    <h2 class="h6 fw-bold text-white mb-0">5 Riwayat Sesi Terakhir</h2>
                </div>
                <a href="{{ route('member.sessions.index') }}" class="btn btn-sm nz-btn-cyber">
                    <i class="bi bi-list-ul me-1"></i> Lihat Semua Riwayat
                </a>
            </div>
            <div class="table-responsive nz-table-console">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Invoice</th>
                            <th>Unit PC</th>
                            <th>Mode</th>
                            <th>Waktu Mulai</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-end">Total Bayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myRecentSessions as $recentSession)
                            <tr>
                                <td class="ps-4 fw-bold nz-mono small text-info">{{ $recentSession->invoice_code }}</td>
                                <td>
                                    <span class="fw-semibold nz-mono text-white">{{ $recentSession->computer->pc_number ?? '-' }}</span>
                                    <small class="text-secondary d-block">{{ $recentSession->computer->category->name ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($recentSession->billing_type === 'package')
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ $recentSession->package->name ?? 'Paket' }}</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Open Billing</span>
                                    @endif
                                </td>
                                <td class="small nz-mono text-secondary">{{ $recentSession->start_time?->format('d M Y, H:i') ?? '-' }}</td>
                                <td class="text-center small nz-mono">
                                    @if($recentSession->session_status === 'completed')
                                        {{ $recentSession->duration_minutes ?? 0 }} mnt
                                    @else
                                        <span class="text-info">Berjalan</span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold nz-mono text-white">
                                    Rp {{ number_format($recentSession->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if($recentSession->session_status === 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-info text-dark">Aktif</span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    @if($recentSession->session_status === 'completed')
                                        <a href="{{ route('billing.receipt', $recentSession->id) }}" class="btn btn-outline-info btn-sm">
                                            <i class="bi bi-receipt me-1"></i> Nota
                                        </a>
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
                                    Belum ada riwayat sesi bermain pada akun Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- Executive Telemetry Dashboard (Admin & Operator) -->
        <div class="nz-card p-4 mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 d-inline-flex align-items-center gap-2 px-3 py-1">
                            <span class="nz-led-dot is-emerald"></span>
                            <span class="nz-mono">ARENA TELEMETRY ACTIVE</span>
                        </span>
                        <span class="badge {{ auth()->user()->role === 'admin' ? 'nz-role-admin' : 'nz-role-operator' }} text-uppercase">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <h2 class="h4 fw-bold text-white mb-1">Selamat bertugas, {{ auth()->user()->name }}</h2>
                    <p class="text-secondary small mb-0">
                        Ringkasan kondisi arena, kesiapan rig PC, sesi billing aktif, dan omzet harian NETZONE OS secara real-time.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <a href="{{ route('billing.index') }}" class="btn nz-btn-cyber px-3 py-2 fw-semibold">
                        <i class="bi bi-display me-1"></i> Arena Floor Map
                    </a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('reports.financial') }}" class="btn btn-outline-light px-3 py-2 fw-semibold">
                            <i class="bi bi-graph-up-arrow me-1"></i> Laporan Keuangan
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4-Column Telemetry KPI Grid -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
            <div class="col">
                <div class="nz-kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="nz-kpi-label mb-1">Total Unit PC</div>
                            <div class="nz-kpi-value">{{ $totalComputers }}</div>
                            <div class="nz-kpi-meta">{{ $availableComputers }} tersedia &bull; {{ $maintenanceComputers }} maintenance</div>
                        </div>
                        <div class="nz-kpi-icon is-cyan">
                            <i class="bi bi-pc-display-horizontal"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="nz-kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="nz-kpi-label mb-1">Rig Digunakan / Siap</div>
                            <div class="nz-kpi-value text-success">{{ $inUseComputers }} / {{ $availableComputers }}</div>
                            <div class="nz-kpi-meta">unit aktif vs standby</div>
                        </div>
                        <div class="nz-kpi-icon is-emerald">
                            <i class="bi bi-controller"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="nz-kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="nz-kpi-label mb-1">Sesi Billing Aktif</div>
                            <div class="nz-kpi-value text-info">{{ $activeSessions }}</div>
                            <div class="nz-kpi-meta">{{ $totalMembers }} member terdaftar</div>
                        </div>
                        <div class="nz-kpi-icon is-violet">
                            <i class="bi bi-stopwatch-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="nz-kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="nz-kpi-label mb-1">Pendapatan Hari Ini</div>
                            <div class="nz-kpi-value text-warning">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                            <div class="nz-kpi-meta">{{ now()->translatedFormat('d M Y') }} (Lunas)</div>
                        </div>
                        <div class="nz-kpi-icon is-amber">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Arena Station Overview -->
        <div class="nz-card overflow-hidden" data-console-wrapper>
            <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-display-fill text-info fs-5"></i>
                    <div>
                        <h2 class="h6 fw-bold text-white mb-0">Live Arena Station Overview</h2>
                        <small class="text-secondary">Pantau status seluruh rig PC dan lompat cepat ke konsol billing.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="nz-count-badge" data-table-count>{{ $computers->count() }} data</span>
                    <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-info">
                        <i class="bi bi-person-badge me-1"></i> Member ({{ $totalMembers }})
                    </a>
                </div>
            </div>

            <div class="nz-console-toolbar">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="nz-filter-pill is-active" data-table-filter="all">Semua</button>
                    <button type="button" class="nz-filter-pill" data-table-filter="available">Tersedia</button>
                    <button type="button" class="nz-filter-pill" data-table-filter="in_use">Digunakan</button>
                    <button type="button" class="nz-filter-pill" data-table-filter="maintenance">Maintenance</button>
                </div>
                <div class="nz-input-group nz-console-search">
                    <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari PC, kategori, spek..." data-table-search>
                </div>
            </div>

            <div class="table-responsive nz-table-console">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4 nz-col-no">#</th>
                            <th>Nomor PC</th>
                            <th>Kategori</th>
                            <th class="nz-col-specs">Spesifikasi</th>
                            <th class="nz-col-price">Tarif Reguler / Member</th>
                            <th class="text-center nz-col-status">Status</th>
                            <th class="text-end pe-4 nz-col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($computers as $index => $computer)
                            @php
                                $isVip = str_contains(strtolower($computer->category->name ?? ''), 'vip');
                                $searchHaystack = strtolower($computer->pc_number . ' ' . ($computer->category->name ?? '') . ' ' . ($computer->specs ?? ''));
                            @endphp
                            <tr data-console-row data-filter-value="{{ $computer->status }}" data-search-text="{{ $searchHaystack }}">
                                <td class="ps-4 nz-mono text-secondary">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($computer->status === 'available')
                                            <span class="nz-led-dot is-emerald"></span>
                                        @elseif($computer->status === 'in_use')
                                            <span class="nz-led-dot is-cyan"></span>
                                        @else
                                            <span class="nz-led-dot is-amber"></span>
                                        @endif
                                        <span class="fw-bold nz-mono text-white">{{ $computer->pc_number }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }}">
                                        {{ $computer->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="nz-spec-text">{{ $computer->specs ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold nz-mono text-white">Rp {{ number_format($computer->category->hourly_rate ?? 0, 0, ',', '.') }} / jam</div>
                                    @if($computer->category?->member_hourly_rate)
                                        <small class="text-success nz-mono">Member: Rp {{ number_format($computer->category->member_hourly_rate, 0, ',', '.') }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($computer->status === 'available')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                            Tersedia
                                        </span>
                                    @elseif($computer->status === 'in_use')
                                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2">
                                            Digunakan
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2">
                                            Maintenance
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('billing.index') }}" class="btn btn-sm nz-btn-cyber">
                                        <i class="bi bi-display me-1"></i> Arena Monitor
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data unit PC.
                                </td>
                            </tr>
                        @endforelse
                        <tr class="d-none" data-table-empty>
                            <td colspan="7" class="text-center py-4 text-secondary">
                                Tidak ada unit PC yang cocok dengan filter atau kata kunci pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
