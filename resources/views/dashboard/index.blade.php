@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Ringkasan Warnet')

@section('content')
    <!-- 5 Kartu Statistik -->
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
            <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                Total: {{ $totalComputers }} Unit
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 60px;">#</th>
                            <th>Nomor PC</th>
                            <th>Kategori</th>
                            <th>Spesifikasi</th>
                            <th>Tarif / Jam</th>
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
                                    <span class="badge {{ str_contains(strtolower($computer->pcCategory->name ?? ''), 'vip') ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                        {{ $computer->pcCategory->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $computer->specs ?? '-' }}</td>
                                <td class="fw-semibold">
                                    Rp {{ number_format($computer->pcCategory->hourly_rate ?? 0, 0, ',', '.') }}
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
@endsection
