@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', auth()->user()->role === 'member' ? 'Portal Member Warnet' : 'Dashboard Ringkasan Warnet')

@section('content')
    @if(auth()->user()->role === 'member')
        <!-- Tampilan Khusus Member -->
        <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">PC Tersedia Saat Ini</div>
                            <div class="h3 fw-bold mb-0 text-success">{{ $availableComputers }}</div>
                            <small class="text-muted">dari {{ $totalComputers }} unit PC</small>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-pc-display"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Total Sesi Bermain</div>
                            <div class="h3 fw-bold mb-0 text-primary">{{ $myTotalSessions }}</div>
                            <small class="text-muted">riwayat kunjungan</small>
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
                                {{ intdiv($myTotalMinutes, 60) }} Jam {{ $myTotalMinutes % 60 }} Menit
                            </div>
                            <small class="text-muted">akumulasi waktu billing</small>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Keuntungan Tarif Member -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-stars text-warning fs-5"></i>
                    <h2 class="h6 fw-bold mb-0">Daftar Tarif Khusus Member Anda</h2>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                    Status Member Aktif
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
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
                                @endphp
                                <tr>
                                    <td class="ps-4 fw-bold">{{ $category->name }}</td>
                                    <td class="text-muted {{ $discount > 0 ? 'text-decoration-line-through' : '' }}">
                                        Rp {{ number_format($category->hourly_rate, 0, ',', '.') }}
                                    </td>
                                    <td class="fw-bold text-success">
                                        Rp {{ number_format($effectiveRate, 0, ',', '.') }}
                                        @if($discount > 0)
                                            <span class="badge bg-success ms-1">Hemat Rp {{ number_format($discount, 0, ',', '.') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small pe-4">{{ $category->description ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Belum ada kategori PC.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Status Ketersediaan Unit PC untuk Member -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-display-fill text-primary fs-5"></i>
                    <h2 class="h6 fw-bold mb-0">Ketersediaan Unit PC Saat Ini</h2>
                </div>
                <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                    {{ $availableComputers }} Tersedia / {{ $totalComputers }} Unit
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Nomor PC</th>
                                <th>Kategori</th>
                                <th>Spesifikasi</th>
                                <th>Tarif Member / Jam</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($computers as $index => $computer)
                                @php
                                    $memberRate = $computer->category->member_hourly_rate ?? $computer->category->hourly_rate ?? 0;
                                @endphp
                                <tr>
                                    <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $computer->pc_number }}</td>
                                    <td>
                                        <span class="badge {{ str_contains(strtolower($computer->category->name ?? ''), 'vip') ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                            {{ $computer->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">{{ $computer->specs ?? '-' }}</td>
                                    <td class="fw-semibold text-success">
                                        Rp {{ number_format($memberRate, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center pe-4">
                                        @if($computer->status === 'available')
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i> Tersedia
                                            </span>
                                        @elseif($computer->status === 'in_use')
                                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">
                                                <i class="bi bi-play-circle me-1"></i> Digunakan
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2">
                                                <i class="bi bi-wrench-adjustable me-1"></i> Maintenance
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data unit PC.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 5 Riwayat Sesi Terakhir Member -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-info fs-5"></i>
                    <h2 class="h6 fw-bold mb-0">5 Riwayat Sesi Terakhir</h2>
                </div>
                <a href="{{ route('member.sessions.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-list-ul me-1"></i> Lihat Semua Riwayat
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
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
                                    <td class="ps-4 fw-bold font-monospace small">{{ $recentSession->invoice_code }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $recentSession->computer->pc_number ?? '-' }}</span>
                                        <small class="text-muted d-block">{{ $recentSession->computer->category->name ?? '-' }}</small>
                                    </td>
                                    <td>
                                        @if($recentSession->billing_type === 'package')
                                            <span class="badge bg-info text-dark">{{ $recentSession->package->name ?? 'Paket' }}</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Open Billing</span>
                                        @endif
                                    </td>
                                    <td class="small">{{ $recentSession->start_time?->format('d M Y, H:i') ?? '-' }}</td>
                                    <td class="text-center small">
                                        @if($recentSession->session_status === 'completed')
                                            {{ $recentSession->duration_minutes ?? 0 }} mnt
                                        @else
                                            <span class="text-muted">Berjalan</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp {{ number_format($recentSession->grand_total, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if($recentSession->session_status === 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-primary">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        @if($recentSession->session_status === 'completed')
                                            <a href="{{ route('billing.receipt', $recentSession->id) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-receipt me-1"></i> Nota
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Belum ada riwayat sesi bermain pada akun Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <!-- Tampilan Admin & Operator -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">PC Tersedia</div>
                            <div class="h3 fw-bold mb-0 text-success">{{ $availableComputers }}</div>
                            <small class="text-muted">dari {{ $totalComputers }} unit PC</small>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-pc-display"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">PC Digunakan</div>
                            <div class="h3 fw-bold mb-0 text-primary">{{ $inUseComputers }}</div>
                            <small class="text-muted">sedang dipakai</small>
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
                            <div class="text-muted small fw-semibold mb-1">PC Maintenance</div>
                            <div class="h3 fw-bold mb-0 text-warning">{{ $maintenanceComputers }}</div>
                            <small class="text-muted">dalam perbaikan</small>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-tools"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Sesi Aktif</div>
                            <div class="h3 fw-bold mb-0 text-info">{{ $activeSessions }}</div>
                            <small class="text-muted">billing berjalan</small>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-stopwatch-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Pendapatan Hari Ini</div>
                            <div class="h4 fw-bold mb-0 text-dark">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                            <small class="text-muted">{{ now()->translatedFormat('d M Y') }}</small>
                        </div>
                        <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Ringkasan Status Unit PC -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-display-fill text-primary fs-5"></i>
                    <h2 class="h6 fw-bold mb-0">Ringkasan Status Seluruh Unit PC</h2>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-person-badge me-1"></i> Kelola Member ({{ $totalMembers }})
                    </a>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary border py-2">
                        Total: {{ $totalComputers }} Unit
                    </span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Nomor PC</th>
                                <th>Kategori</th>
                                <th>Spesifikasi</th>
                                <th>Tarif Reguler / Member</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($computers as $index => $computer)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-pc-display text-secondary"></i>
                                            <span class="fw-bold text-dark">{{ $computer->pc_number }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ str_contains(strtolower($computer->category->name ?? ''), 'vip') ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                            {{ $computer->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">{{ $computer->specs ?? '-' }}</td>
                                    <td>
                                        <div class="fw-semibold">Rp {{ number_format($computer->category->hourly_rate ?? 0, 0, ',', '.') }} / jam</div>
                                        @if($computer->category?->member_hourly_rate)
                                            <small class="text-success">Member: Rp {{ number_format($computer->category->member_hourly_rate, 0, ',', '.') }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        @if($computer->status === 'available')
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i> Tersedia
                                            </span>
                                        @elseif($computer->status === 'in_use')
                                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">
                                                <i class="bi bi-play-circle me-1"></i> Digunakan
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2">
                                                <i class="bi bi-wrench-adjustable me-1"></i> Maintenance
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada data unit PC.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
