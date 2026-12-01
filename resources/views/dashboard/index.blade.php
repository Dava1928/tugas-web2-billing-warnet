@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', auth()->user()->role === 'member' ? 'Gamer Arena Lobby' : 'Executive Arena Telemetry')

@section('content')
    @if(auth()->user()->role === 'member')
        @php
            $memberUser = auth()->user();
            $memberInitials = collect(explode(' ', trim($memberUser->name)))
                ->filter()
                ->take(2)
                ->map(fn (string $part) => strtoupper(mb_substr($part, 0, 1)))
                ->implode('');

            $playedHours = intdiv($myTotalMinutes, 60);

            if ($playedHours >= 50) {
                $rankName = 'NETZONE LEGEND';
                $rankClass = 'is-legend';
                $rankIcon = 'bi-trophy-fill';
                $nextRankText = 'Tier Tertinggi Tercapai';
                $rankPercentExact = 100;
            } elseif ($playedHours >= 20) {
                $rankName = 'TACTICAL ELITE';
                $rankClass = 'is-elite';
                $rankIcon = 'bi-gem';
                $nextTargetMins = 3000;
                $rankPercentExact = min(100, max(0, round((($myTotalMinutes - 1200) / ($nextTargetMins - 1200)) * 100)));
                $nextRankText = 'Menuju NETZONE LEGEND (50 Jam)';
            } elseif ($playedHours >= 5) {
                $rankName = 'CYBER VETERAN';
                $rankClass = 'is-veteran';
                $rankIcon = 'bi-shield-shaded';
                $nextTargetMins = 1200;
                $rankPercentExact = min(100, max(0, round((($myTotalMinutes - 300) / ($nextTargetMins - 300)) * 100)));
                $nextRankText = 'Menuju TACTICAL ELITE (20 Jam)';
            } else {
                $rankName = 'ARENA ROOKIE';
                $rankClass = 'is-rookie';
                $rankIcon = 'bi-stars';
                $nextTargetMins = 300;
                $rankPercentExact = min(100, max(0, round(($myTotalMinutes / $nextTargetMins) * 100)));
                $nextRankText = 'Menuju CYBER VETERAN (5 Jam)';
            }

            $rankWidthStep = (int) (round($rankPercentExact / 5) * 5);
        @endphp

        {{-- Active Session Live HUD (Kondisional jika member sedang bermain) --}}
        @if($myActiveSession)
            <div
                class="nz-active-match-hud mb-4"
                data-live-session
                data-start-time="{{ $myActiveSession->start_time->toIso8601String() }}"
                data-billing-type="{{ $myActiveSession->billing_type }}"
                data-hourly-rate="{{ $myActiveSession->applied_hourly_rate }}"
                data-duration-minutes="{{ $myActiveSession->duration_minutes ?? 0 }}"
                data-package-price="{{ $myActiveSession->pc_total_cost }}"
                data-fnb-total="{{ $myActiveSession->fnb_total_cost }}"
            >
                <div class="row g-3 align-items-center">
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="nz-led-dot is-cyan"></span>
                            <span class="nz-mono small text-info fw-bold text-uppercase">LIVE MATCH SESSION BERJALAN</span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="nz-pc-rig-number">{{ $myActiveSession->computer->pc_number ?? 'PC' }}</span>
                            <span class="badge {{ str_contains(strtolower($myActiveSession->computer->category->name ?? ''), 'vip') ? 'nz-badge-vip' : 'bg-secondary' }}">
                                {{ $myActiveSession->computer->category->name ?? '-' }}
                            </span>
                            @if($myActiveSession->billing_type === 'package')
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                    Paket: {{ $myActiveSession->package->name ?? '-' }}
                                </span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                    Open Billing
                                </span>
                            @endif
                        </div>
                        <div class="small text-secondary mt-1 nz-mono">
                            Invoice: {{ $myActiveSession->invoice_code }} &bull; Mulai {{ $myActiveSession->start_time?->format('H:i:s') }}
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3 text-lg-center">
                        <div class="nz-hud-pit py-2 px-3">
                            <div class="nz-mono small text-secondary text-uppercase">
                                {{ $myActiveSession->billing_type === 'package' ? 'Sisa Waktu' : 'Durasi Berjalan' }}
                            </div>
                            <span class="badge bg-dark text-white nz-rig-timer mt-1" data-live-timer>00:00:00</span>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3 text-lg-end">
                        <div class="nz-hud-pit py-2 px-3">
                            <div class="nz-mono small text-secondary text-uppercase">Estimasi Tagihan</div>
                            <div class="fs-5 fw-bold text-info nz-mono mt-1" data-live-total>
                                Rp {{ number_format($myActiveSession->grand_total, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Player Identity & Rank Progression Banner --}}
        <section class="nz-player-banner mb-4" aria-label="Profil dan Peringkat Member">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="nz-player-avatar">{{ $memberInitials ?: 'MB' }}</div>
                        <div class="min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="nz-rank-badge {{ $rankClass }}">
                                    <i class="bi {{ $rankIcon }}"></i>
                                    <span>{{ $rankName }}</span>
                                </span>
                            </div>
                            <h2 class="h4 fw-bold text-white mb-1 text-truncate">{{ $memberUser->name }}</h2>
                            <div class="nz-mono small text-secondary text-truncate">
                                {{ $memberUser->email }} @if($memberUser->phone) &bull; {{ $memberUser->phone }} @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span class="text-secondary">{{ $nextRankText }}</span>
                            <span class="nz-mono text-info fw-semibold">{{ $rankPercentExact }}%</span>
                        </div>
                        <div class="nz-progress-track">
                            <div class="nz-progress-fill nz-w-{{ $rankWidthStep }}"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="nz-hud-pit h-100">
                                <div class="nz-kpi-label mb-1">Total Sesi</div>
                                <div class="fs-4 fw-bold text-info nz-mono">{{ number_format($myTotalSessions, 0, ',', '.') }}</div>
                                <small class="text-secondary">kunjungan arena</small>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="nz-hud-pit h-100">
                                <div class="nz-kpi-label mb-1">Jam Bermain</div>
                                <div class="fs-4 fw-bold text-white nz-mono">
                                    {{ intdiv($myTotalMinutes, 60) }}j {{ $myTotalMinutes % 60 }}m
                                </div>
                                <small class="text-secondary">total selesai</small>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="nz-hud-pit h-100">
                                <div class="nz-kpi-label mb-1">Pengeluaran</div>
                                <div class="fs-5 fw-bold text-success nz-mono">Rp {{ number_format($myTotalSpent, 0, ',', '.') }}</div>
                                <small class="text-secondary">transaksi lunas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Live Arena Radar & Katalog Tarif Member --}}
        <section class="mb-4" aria-label="Radar Ketersediaan Unit dan Tarif Member">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-broadcast text-info"></i>
                        <span>Live Arena Radar &amp; Tarif Khusus Member</span>
                    </h2>
                    <small class="text-secondary">Pantau kekosongan unit PC per kategori secara langsung sebelum menuju arena.</small>
                </div>
                <span class="nz-count-badge">{{ $availableComputers }} / {{ $totalComputers }} Unit Tersedia</span>
            </div>

            <div class="row g-3 mb-4">
                @forelse($categories as $category)
                    @php
                        $totalCatUnits = (int) ($category->computers_count ?? 0);
                        $availCatUnits = (int) ($category->available_computers_count ?? 0);
                        $availPercent = $totalCatUnits > 0 ? ($availCatUnits / $totalCatUnits) * 100 : 0;
                        $availWidthStep = (int) (round($availPercent / 5) * 5);
                        $effectiveRate = $category->member_hourly_rate ?? $category->hourly_rate;
                        $discount = $category->hourly_rate - $effectiveRate;
                        $savingPercent = $category->hourly_rate > 0 ? round(($discount / $category->hourly_rate) * 100) : 0;
                        $isVipCategory = str_contains(strtolower($category->name), 'vip');
                    @endphp
                    <div class="col-md-6">
                        <article class="nz-radar-card h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="nz-led-dot {{ $availCatUnits > 0 ? 'is-emerald' : 'is-amber' }}"></span>
                                    <span class="badge {{ $isVipCategory ? 'nz-badge-vip' : 'bg-secondary' }} px-3 py-2">
                                        {{ $category->name }}
                                    </span>
                                </div>
                                <span class="nz-mono fw-bold {{ $availCatUnits > 0 ? 'text-success' : 'text-warning' }}">
                                    {{ $availCatUnits }} / {{ $totalCatUnits }} Tersedia
                                </span>
                            </div>

                            <div class="nz-progress-track mb-3">
                                <div class="nz-progress-fill nz-w-{{ $availWidthStep }} {{ $availCatUnits === 0 ? 'is-critical' : ($availPercent <= 25 ? 'is-warning' : '') }}"></div>
                            </div>

                            <p class="small text-secondary mb-3">{{ $category->description ?? 'Unit PC siap digunakan di arena.' }}</p>

                            <div class="nz-hud-pit mt-auto d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="small text-secondary">Tarif Member / Jam</div>
                                    @if($discount > 0)
                                        <span class="nz-mono small text-secondary text-decoration-line-through me-2">
                                            Rp {{ number_format($category->hourly_rate, 0, ',', '.') }}
                                        </span>
                                    @endif
                                    <span class="fw-bold nz-mono fs-5 text-info">
                                        Rp {{ number_format($effectiveRate, 0, ',', '.') }}
                                    </span>
                                </div>
                                @if($savingPercent > 0)
                                    <span class="badge nz-badge-vip px-3 py-2">Hemat {{ $savingPercent }}%</span>
                                @else
                                    <span class="badge bg-secondary">Standar</span>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="nz-card p-4 text-center text-secondary">Belum ada kategori PC tersedia.</div>
                    </div>
                @endforelse
            </div>

            {{-- Ringkasan Paket Billing Hemat Aktif --}}
            @if($activePackages->isNotEmpty())
                <div class="nz-card p-3 p-md-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h3 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-box-seam text-warning"></i>
                            <span>Paket Billing Hemat Aktif</span>
                        </h3>
                        <span class="nz-mono small text-secondary">Tersedia di Meja Operator</span>
                    </div>
                    <div class="row g-2">
                        @foreach($activePackages as $pkg)
                            <div class="col-sm-6 col-lg-3">
                                <div class="nz-hud-pit h-100 py-2 px-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <span class="fw-bold text-white small text-truncate">{{ $pkg->name }}</span>
                                        <span class="badge {{ str_contains(strtolower($pkg->category->name ?? ''), 'vip') ? 'nz-badge-vip' : 'bg-secondary' }}">
                                            {{ $pkg->category->name ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center nz-mono small">
                                        <span class="text-secondary">{{ $pkg->duration_minutes }} mnt</span>
                                        <span class="fw-bold text-info">Rp {{ number_format($pkg->price, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- 5 Riwayat Sesi Terakhir Member --}}
        <div class="nz-card overflow-hidden">
            <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-info fs-5"></i>
                    <div>
                        <h2 class="h6 fw-bold text-white mb-0">5 Riwayat Sesi Terakhir</h2>
                        <small class="text-secondary">Akses cepat nota digital transaksi terakhir Anda.</small>
                    </div>
                </div>
                <a href="{{ route('member.sessions.index') }}" class="btn btn-sm nz-btn-cyber">
                    <i class="bi bi-list-ul me-1"></i> Semua Riwayat Bermain
                </a>
            </div>
            <div class="table-responsive nz-table-console">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Invoice</th>
                            <th>Unit PC</th>
                            <th>Mode Billing</th>
                            <th>Waktu Mulai</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-end">Total Bayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myRecentSessions as $recentSession)
                            @php
                                $recentVip = str_contains(strtolower($recentSession->computer->category->name ?? ''), 'vip');
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold nz-mono small text-info">{{ $recentSession->invoice_code }}</td>
                                <td>
                                    <span class="fw-semibold nz-mono text-white">{{ $recentSession->computer->pc_number ?? '-' }}</span>
                                    <span class="badge {{ $recentVip ? 'nz-badge-vip' : 'bg-secondary' }} ms-1">
                                        {{ $recentSession->computer->category->name ?? '-' }}
                                    </span>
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
                                            <i class="bi bi-receipt me-1"></i> Lihat Nota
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
    @if(auth()->user()->role === 'member')
        <script src="{{ asset('js/member-lobby.js') }}"></script>
    @else
        <script src="{{ asset('js/data-console.js') }}"></script>
    @endif
@endpush
