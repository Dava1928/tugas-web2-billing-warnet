@extends('layouts.app')

@section('title', 'Arena Floor Map & Station Telemetry')
@section('page-title', 'Arena Floor Map & Station Telemetry')

@section('content')
@php
    $categories = $computers->pluck('category')->filter()->unique('id')->sortBy('name');
@endphp

<div class="container-fluid px-0" id="billing-monitor">
    {{-- Header Telemetri & Jam Server --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="nz-auth-kicker mb-1">REAL-TIME STATION TELEMETRY</div>
            <h2 class="h4 fw-bold text-white mb-1">Arena Floor Map &amp; Station Telemetry</h2>
            <p class="text-secondary small mb-0">Pantau ketersediaan rig PC, jalankan sesi billing, dan awasi argometer pelanggan secara real-time.</p>
        </div>
        <div class="nz-telemetry-clock align-self-start align-self-md-center">
            <span class="nz-led-dot is-cyan"></span>
            <span class="text-secondary small">SERVER</span>
            <span id="live-server-clock" class="fw-bold">--:--:--</span>
        </div>
    </div>

    {{-- 4 Kartu KPI Telemetri --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="nz-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">PC Tersedia</div>
                        <div class="fs-3 fw-bold text-success nz-mono">{{ $stats['available'] }}</div>
                        <small class="text-muted">siap digunakan</small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                        <i class="bi bi-pc-display"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="nz-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">Sedang Digunakan</div>
                        <div class="fs-3 fw-bold text-info nz-mono">{{ $stats['in_use'] }}</div>
                        <small class="text-muted">rig aktif</small>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                        <i class="bi bi-controller"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="nz-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">Maintenance</div>
                        <div class="fs-3 fw-bold text-warning nz-mono">{{ $stats['maintenance'] }}</div>
                        <small class="text-muted">dalam perbaikan</small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                        <i class="bi bi-tools"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="nz-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">Sesi Aktif</div>
                        <div class="fs-3 fw-bold text-primary nz-mono">{{ $stats['activeSessions'] }}</div>
                        <small class="text-muted">billing berjalan</small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                        <i class="bi bi-stopwatch"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tactical Arena Filter & Search Bar --}}
    @if ($computers->isNotEmpty())
        <div id="arenaFilterToolbar" class="nz-filter-bar mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-xl-8">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="nz-mono small text-secondary me-1">STATUS:</span>
                        <button type="button" class="nz-filter-pill is-active" data-filter-status="all">
                            <span>Semua Unit</span>
                            <span class="nz-filter-count">{{ $computers->count() }}</span>
                        </button>
                        <button type="button" class="nz-filter-pill" data-filter-status="available">
                            <span class="nz-led-dot is-emerald"></span>
                            <span>Tersedia</span>
                            <span class="nz-filter-count">{{ $stats['available'] }}</span>
                        </button>
                        <button type="button" class="nz-filter-pill" data-filter-status="in_use">
                            <span class="nz-led-dot is-cyan"></span>
                            <span>Digunakan</span>
                            <span class="nz-filter-count">{{ $stats['in_use'] }}</span>
                        </button>
                        <button type="button" class="nz-filter-pill" data-filter-status="maintenance">
                            <span class="nz-led-dot is-amber"></span>
                            <span>Maintenance</span>
                            <span class="nz-filter-count">{{ $stats['maintenance'] }}</span>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="nz-mono small text-secondary me-1">KATEGORI:</span>
                        <button type="button" class="nz-filter-pill is-active" data-filter-category="all">
                            <span>Semua Kategori</span>
                        </button>
                        @foreach ($categories as $category)
                            <button type="button" class="nz-filter-pill" data-filter-category="{{ $category->id }}">
                                <span>{{ $category->name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <label for="rigSearchInput" class="visually-hidden">Cari Rig atau Pelanggan</label>
                    <div class="nz-input-group">
                        <span class="nz-input-addon">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="rigSearchInput"
                            class="form-control"
                            placeholder="Cari nomor PC, kategori, atau pelanggan..."
                            autocomplete="off"
                        >
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($computers->isEmpty())
        <div class="nz-card">
            <div class="card-body text-center py-5 text-secondary">
                <i class="bi bi-pc-display-horizontal fs-1 d-block mb-2 text-info"></i>
                <div class="fw-semibold text-white mb-1">Belum Ada Unit PC Terdaftar</div>
                <small>Silakan tambahkan unit komputer terlebih dahulu melalui menu Manajemen Admin.</small>
            </div>
        </div>
    @else
        {{-- Grid Kartu Rig Telemetri --}}
        <div class="row g-3" id="arenaRigGrid">
            @foreach ($computers as $pc)
                @php
                    $session = $pc->activeSession;
                    $regularRate = (int) ($pc->category->hourly_rate ?? 0);
                    $memberRate = (int) ($pc->category->member_hourly_rate ?? $regularRate);
                    $isVip = str_contains(strtolower($pc->category->name ?? ''), 'vip');
                    $searchHaystack = strtolower($pc->pc_number . ' ' . ($pc->category->name ?? '') . ' ' . ($session->customer_name ?? ''));
                @endphp

                <div
                    class="col-12 col-md-6 col-xl-3"
                    data-rig-item
                    data-rig-status="{{ $pc->status }}"
                    data-rig-category="{{ $pc->pc_category_id }}"
                    data-rig-search="{{ $searchHaystack }}"
                >
                    @if ($pc->status === 'available')
                        <article class="nz-pc-rig is-available h-100 d-flex flex-column">
                            <div class="card-header d-flex justify-content-between align-items-center py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="nz-led-dot is-emerald"></span>
                                    <div>
                                        <div class="nz-pc-rig-number lh-1">{{ $pc->pc_number }}</div>
                                    </div>
                                </div>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }}">
                                    {{ $pc->category->name ?? 'Reguler' }}
                                </span>
                            </div>

                            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        SIAP / TERSEDIA
                                    </span>
                                    <span class="nz-mono small text-secondary">STANDBY</span>
                                </div>

                                @if ($pc->specs)
                                    <div class="nz-spec-strip mb-3">
                                        <i class="bi bi-cpu text-info mt-1"></i>
                                        <span>{{ $pc->specs }}</span>
                                    </div>
                                @endif

                                <div class="nz-hud-pit mb-3 mt-auto">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-secondary">Tarif Reguler</span>
                                        <span class="fw-semibold nz-mono text-white">Rp {{ number_format($regularRate, 0, ',', '.') }}/jam</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-secondary">Tarif Member</span>
                                        <span class="fw-semibold nz-mono text-success">Rp {{ number_format($memberRate, 0, ',', '.') }}/jam</span>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="btn nz-btn-cyber w-100 fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#startSessionModal"
                                    data-action="open-start-modal"
                                    data-pc-id="{{ $pc->id }}"
                                    data-pc-number="{{ $pc->pc_number }}"
                                    data-category-id="{{ $pc->pc_category_id }}"
                                    data-category-name="{{ $pc->category->name ?? '-' }}"
                                    data-rate="{{ $regularRate }}"
                                    data-regular-rate="{{ $regularRate }}"
                                    data-member-rate="{{ $memberRate }}"
                                >
                                    <i class="bi bi-play-circle-fill me-1"></i> Mulai Sesi
                                </button>
                            </div>
                        </article>
                    @elseif ($pc->status === 'in_use' && $session)
                        <article
                            class="nz-pc-rig is-in-use h-100 d-flex flex-column"
                            data-live-session
                            data-start-time="{{ $session->start_time->toIso8601String() }}"
                            data-billing-type="{{ $session->billing_type }}"
                            data-hourly-rate="{{ $session->applied_hourly_rate }}"
                            data-duration-minutes="{{ $session->duration_minutes ?? 0 }}"
                            data-package-price="{{ $session->pc_total_cost }}"
                            data-fnb-total="{{ $session->fnb_total_cost }}"
                        >
                            <div class="card-header d-flex justify-content-between align-items-center py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="nz-led-dot is-cyan"></span>
                                    <div>
                                        <div class="nz-pc-rig-number lh-1">{{ $pc->pc_number }}</div>
                                    </div>
                                </div>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }}">
                                    {{ $pc->category->name ?? '-' }}
                                </span>
                            </div>

                            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                <div class="mb-2">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="fw-bold text-white text-truncate">{{ $session->customer_name }}</div>
                                        <span class="badge {{ $session->member_id ? 'nz-badge-vip' : 'bg-secondary' }}">
                                            {{ $session->member_id ? 'MEMBER' : 'TAMU' }}
                                        </span>
                                    </div>
                                    <div class="mt-1">
                                        @if ($session->billing_type === 'package')
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                                PAKET{{ $session->package ? ': ' . $session->package->name : '' }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                                OPEN BILLING
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="nz-hud-pit my-2 text-center">
                                    <div class="nz-mono small text-secondary text-uppercase mb-1">
                                        {{ $session->billing_type === 'package' ? 'Sisa Waktu Paket' : 'Durasi Berjalan' }}
                                    </div>
                                    <span class="badge bg-dark text-white nz-rig-timer" data-live-timer>00:00:00</span>

                                    @if ($session->billing_type === 'package')
                                        <div class="nz-progress-track mt-2">
                                            <div class="nz-progress-fill nz-w-100" data-live-progress></div>
                                        </div>
                                    @endif
                                </div>

                                <div class="border-top border-secondary border-opacity-25 pt-2 mt-auto mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-secondary">Estimasi Biaya PC</span>
                                        <span class="fw-semibold nz-mono text-white" data-live-pc-cost>Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-secondary">Kantin F&amp;B</span>
                                        <span class="fw-semibold nz-mono text-white">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold border-top border-secondary border-opacity-25 pt-1 mt-1">
                                        <span class="text-secondary">Estimasi Total</span>
                                        <span class="text-info nz-mono" data-live-total>Rp {{ number_format($session->grand_total, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <a href="{{ route('billing.show', $session->id) }}" class="btn btn-primary w-100 fw-semibold">
                                    <i class="bi bi-receipt-cutoff me-1"></i> Kelola / Checkout
                                </a>
                            </div>
                        </article>
                    @else
                        <article class="nz-pc-rig is-maintenance nz-hazard-surface h-100 d-flex flex-column">
                            <div class="card-header d-flex justify-content-between align-items-center py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="nz-led-dot is-amber"></span>
                                    <div class="nz-pc-rig-number text-warning lh-1">{{ $pc->pc_number }}</div>
                                </div>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }}">
                                    {{ $pc->category->name ?? '-' }}
                                </span>
                            </div>

                            <div class="card-body p-3 d-flex flex-column justify-content-between text-center flex-grow-1">
                                <div class="nz-hud-pit my-auto py-4">
                                    <i class="bi bi-wrench-adjustable-circle fs-1 d-block mb-2 text-warning"></i>
                                    <div class="fw-bold text-white mb-1">Unit Sedang Maintenance</div>
                                    <small class="text-secondary d-block">Rig dinonaktifkan sementara untuk perawatan teknis.</small>
                                </div>

                                @if ($pc->specs)
                                    <div class="nz-spec-strip mt-3 text-start">
                                        <i class="bi bi-cpu text-warning mt-1"></i>
                                        <span>{{ $pc->specs }}</span>
                                    </div>
                                @endif

                                <button type="button" class="btn btn-secondary w-100 mt-3" disabled>
                                    <i class="bi bi-slash-circle me-1"></i> Tidak Tersedia
                                </button>
                            </div>
                        </article>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Empty State Hasil Filter --}}
        <div id="arenaEmptyFilterState" class="nz-card d-none mt-3">
            <div class="card-body text-center py-5">
                <i class="bi bi-search fs-1 text-info d-block mb-2"></i>
                <h3 class="h6 fw-bold text-white mb-1">Tidak Ada Rig yang Cocok dengan Filter</h3>
                <p class="text-secondary small mb-3">Ubah kata kunci pencarian atau reset filter status dan kategori untuk menampilkan seluruh unit PC.</p>
                <button type="button" class="btn nz-btn-cyber px-4" data-action="reset-arena-filters">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter Arena
                </button>
            </div>
        </div>
    @endif
</div>

@push('modals')
{{-- Modal Mulai Sesi --}}
<div class="modal fade" id="startSessionModal" tabindex="-1" aria-labelledby="startSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('billing.start') }}" method="POST" id="startSessionForm">
                @csrf
                <input type="hidden" name="computer_id" id="modalComputerId" value="{{ old('computer_id') }}">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-white d-flex align-items-center gap-2" id="startSessionModalLabel">
                        <i class="bi bi-play-circle-fill text-info"></i>
                        <span>Mulai Billing Rig: <span id="modalPcTitle" class="nz-mono text-info">-</span></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="nz-hud-pit d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="small text-secondary">Kategori Unit</div>
                            <div class="fw-bold text-white" id="modalCategoryName">-</div>
                        </div>
                        <div class="text-end small">
                            <div>Reguler: <strong id="modalRegularRate" class="nz-mono text-white">Rp 0</strong>/jam</div>
                            <div class="text-success">Member: <strong id="modalMemberRate" class="nz-mono">Rp 0</strong>/jam</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="customerTypeGuest" class="form-label fw-semibold d-block small text-secondary">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="customer_type" id="customerTypeGuest" value="guest" data-customer-type-toggle {{ old('customer_type', 'guest') === 'guest' ? 'checked' : '' }}>
                            <label class="btn btn-outline-info" for="customerTypeGuest"><i class="bi bi-person me-1"></i> Tamu / Reguler</label>
                            <input type="radio" class="btn-check" name="customer_type" id="customerTypeMember" value="member" data-customer-type-toggle {{ old('customer_type') === 'member' ? 'checked' : '' }}>
                            <label class="btn btn-outline-info" for="customerTypeMember"><i class="bi bi-person-check me-1"></i> Member Terdaftar</label>
                        </div>
                    </div>

                    <div class="mb-3" id="guestCustomerField">
                        <label for="inputCustomerName" class="form-label fw-semibold small text-secondary">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" id="inputCustomerName" name="customer_name" value="{{ old('customer_name') }}" class="form-control @error('customer_name') is-invalid @enderror" maxlength="100" placeholder="Masukkan nama pelanggan tamu">
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3 d-none" id="memberCustomerField">
                        <label for="selectMemberId" class="form-label fw-semibold small text-secondary">Pilih Akun Member <span class="text-danger">*</span></label>
                        <select id="selectMemberId" name="member_id" class="form-select @error('member_id') is-invalid @enderror">
                            <option value="">-- Pilih Member --</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ (string) old('member_id') === (string) $member->id ? 'selected' : '' }}>{{ $member->name }} ({{ $member->phone ?? $member->email }})</option>
                            @endforeach
                        </select>
                        @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="billingTypeOpen" class="form-label fw-semibold d-block small text-secondary">Mode Billing <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="billing_type" id="billingTypeOpen" value="open" data-billing-type-toggle {{ old('billing_type', 'open') === 'open' ? 'checked' : '' }}>
                            <label class="btn btn-outline-light" for="billingTypeOpen"><i class="bi bi-stopwatch me-1"></i> Open Billing (Per Jam)</label>
                            <input type="radio" class="btn-check" name="billing_type" id="billingTypePackage" value="package" data-billing-type-toggle {{ old('billing_type') === 'package' ? 'checked' : '' }}>
                            <label class="btn btn-outline-light" for="billingTypePackage"><i class="bi bi-box-seam me-1"></i> Paket Waktu</label>
                        </div>
                    </div>

                    <div class="alert alert-info small mb-3" id="openBillingInfo">
                        <i class="bi bi-info-circle me-1"></i> Biaya dihitung otomatis saat checkout (minimal tagihan 15 menit, pembulatan ke atas kelipatan Rp 500).
                    </div>

                    <div class="d-none mb-3" id="packageBillingField">
                        <label for="selectBillingPackage" class="form-label fw-semibold small text-secondary">Pilih Paket Billing <span class="text-danger">*</span></label>
                        <select id="selectBillingPackage" name="billing_package_id" class="form-select @error('billing_package_id') is-invalid @enderror">
                            <option value="">-- Pilih Paket --</option>
                        </select>
                        @error('billing_package_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" id="packageEmptyNotice"></div>
                    </div>

                    {{-- Live Tariff & Estimate Preview Box --}}
                    <div id="modalTariffPreview" class="nz-hud-pit d-flex justify-content-between align-items-center">
                        <div>
                            <div class="nz-mono small text-secondary">TARIF AKTIF TERPILIH</div>
                            <div class="small text-secondary" id="modalTariffSubtitle">Open Billing &bull; Reguler</div>
                            <span id="modalMemberDiscountBadge" class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 d-none"></span>
                        </div>
                        <div class="text-end">
                            <div class="fs-5 fw-bold text-info nz-mono" id="modalTariffAmount">Rp 0 / jam</div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn nz-btn-cyber fw-semibold px-4">
                        <i class="bi bi-play-fill me-1"></i> Mulai Sesi Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

<script id="billing-packages-data" type="application/json">@json($packagesByCategory)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/billing-index.js') }}"></script>
@endpush
