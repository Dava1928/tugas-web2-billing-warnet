@extends('layouts.app')

@section('title', 'Billing & Monitor PC')

@section('content')
<div class="container-fluid py-3" id="billing-monitor">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Billing &amp; Monitor PC</h4>
            <p class="text-muted mb-0">Pantau ketersediaan unit PC, jalankan sesi billing, dan kelola timer pelanggan secara real-time.</p>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2">
            <i class="bi bi-clock me-1"></i>
            <span id="live-server-clock">--:--:--</span>
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small fw-semibold text-uppercase">PC Tersedia</div><div class="fs-3 fw-bold text-success">{{ $stats['available'] }}</div></div>
                    <div class="bg-success-subtle text-success rounded-circle p-3"><i class="bi bi-pc-display fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small fw-semibold text-uppercase">Sedang Digunakan</div><div class="fs-3 fw-bold text-primary">{{ $stats['in_use'] }}</div></div>
                    <div class="bg-primary-subtle text-primary rounded-circle p-3"><i class="bi bi-controller fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small fw-semibold text-uppercase">Maintenance</div><div class="fs-3 fw-bold text-warning">{{ $stats['maintenance'] }}</div></div>
                    <div class="bg-warning-subtle text-warning rounded-circle p-3"><i class="bi bi-tools fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-info">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small fw-semibold text-uppercase">Sesi Aktif</div><div class="fs-3 fw-bold text-info">{{ $stats['activeSessions'] }}</div></div>
                    <div class="bg-info-subtle text-info rounded-circle p-3"><i class="bi bi-stopwatch fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    @if ($computers->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-pc-display-horizontal fs-1 d-block mb-2"></i>
                Belum ada unit PC yang terdaftar pada sistem.
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($computers as $pc)
                @php
                    $session = $pc->activeSession;
                    $regularRate = (int) ($pc->category->hourly_rate ?? 0);
                    $memberRate = (int) ($pc->category->member_hourly_rate ?? $regularRate);
                @endphp
                <div class="col-xl-3 col-md-6">
                    @if ($pc->status === 'available')
                        <div class="card border-0 shadow-sm h-100 border-top border-4 border-success">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                <div><h5 class="fw-bold mb-0">{{ $pc->pc_number }}</h5><small class="text-muted">{{ $pc->category->name ?? 'Tanpa Kategori' }}</small></div>
                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2 py-1">Tersedia</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                @if ($pc->specs)<p class="small text-muted mb-3">{{ $pc->specs }}</p>@endif
                                <div class="bg-light rounded p-3 mb-3 mt-auto">
                                    <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Tarif Reguler:</span><span class="fw-semibold">Rp {{ number_format($regularRate, 0, ',', '.') }}/jam</span></div>
                                    <div class="d-flex justify-content-between small"><span class="text-muted">Tarif Member:</span><span class="fw-semibold text-success">Rp {{ number_format($memberRate, 0, ',', '.') }}/jam</span></div>
                                </div>
                                <button type="button" class="btn btn-success w-100 fw-semibold" data-bs-toggle="modal" data-bs-target="#startSessionModal"
                                    data-action="open-start-modal" data-pc-id="{{ $pc->id }}" data-pc-number="{{ $pc->pc_number }}"
                                    data-category-id="{{ $pc->pc_category_id }}" data-category-name="{{ $pc->category->name ?? '-' }}"
                                    data-regular-rate="{{ $regularRate }}" data-member-rate="{{ $memberRate }}">
                                    <i class="bi bi-play-circle-fill me-1"></i> Mulai Sesi
                                </button>
                            </div>
                        </div>
                    @elseif ($pc->status === 'in_use' && $session)
                        <div class="card border-0 shadow-sm h-100 border-top border-4 border-primary" data-live-session
                            data-start-time="{{ $session->start_time->toIso8601String() }}" data-billing-type="{{ $session->billing_type }}"
                            data-hourly-rate="{{ $session->applied_hourly_rate }}" data-duration-minutes="{{ $session->duration_minutes ?? 0 }}"
                            data-package-price="{{ $session->pc_total_cost }}" data-fnb-total="{{ $session->fnb_total_cost }}">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                <div><h5 class="fw-bold mb-0">{{ $pc->pc_number }}</h5><small class="text-muted">{{ $pc->category->name ?? '-' }}</small></div>
                                <span class="badge bg-primary text-white px-2 py-1">Digunakan</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <div class="fw-bold text-truncate">{{ $session->customer_name }}</div>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <span class="badge {{ $session->member_id ? 'bg-success-subtle text-success-emphasis border border-success-subtle' : 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle' }}">{{ $session->member_id ? 'MEMBER' : 'TAMU' }}</span>
                                        @if ($session->billing_type === 'package')
                                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">PAKET{{ $session->package ? ': ' . $session->package->name : '' }}</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">OPEN BILLING</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="bg-light rounded p-3 my-2 text-center">
                                    <div class="small text-muted text-uppercase mb-1">{{ $session->billing_type === 'package' ? 'Sisa Waktu' : 'Durasi Berjalan' }}</div>
                                    <span class="badge bg-dark text-white fs-5 font-monospace px-3 py-2" data-live-timer>00:00:00</span>
                                </div>
                                <div class="border-top pt-2 mt-auto mb-3">
                                    <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Estimasi Biaya PC:</span><span class="fw-semibold" data-live-pc-cost>Rp {{ number_format($session->pc_total_cost, 0, ',', '.') }}</span></div>
                                    <div class="d-flex justify-content-between small mb-1"><span class="text-muted">F&amp;B:</span><span class="fw-semibold">Rp {{ number_format($session->fnb_total_cost, 0, ',', '.') }}</span></div>
                                    <div class="d-flex justify-content-between fw-bold border-top pt-1 mt-1"><span>Estimasi Total:</span><span class="text-primary" data-live-total>Rp {{ number_format($session->grand_total, 0, ',', '.') }}</span></div>
                                </div>
                                <a href="{{ route('billing.show', $session->id) }}" class="btn btn-primary w-100 fw-semibold"><i class="bi bi-receipt-cutoff me-1"></i> Kelola / Checkout</a>
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm h-100 border-top border-4 border-warning bg-light">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                <div><h5 class="fw-bold mb-0 text-muted">{{ $pc->pc_number }}</h5><small class="text-muted">{{ $pc->category->name ?? '-' }}</small></div>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Maintenance</span>
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between text-center py-4">
                                <div class="text-muted my-auto"><i class="bi bi-wrench-adjustable-circle fs-1 d-block mb-2 text-warning"></i><div class="fw-semibold">Unit Sedang Dinonaktifkan</div><small>PC dalam perbaikan atau perawatan rutin.</small></div>
                                <button type="button" class="btn btn-secondary w-100 mt-3" disabled><i class="bi bi-slash-circle me-1"></i> Tidak Tersedia</button>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="modal fade" id="startSessionModal" tabindex="-1" aria-labelledby="startSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('billing.start') }}" method="POST" id="startSessionForm">
                @csrf
                <input type="hidden" name="computer_id" id="modalComputerId" value="{{ old('computer_id') }}">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="startSessionModalLabel"><i class="bi bi-play-circle me-1"></i> Mulai Billing PC: <span id="modalPcTitle">-</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-light border d-flex justify-content-between align-items-center mb-3">
                        <div><div class="small text-muted">Kategori Unit</div><div class="fw-bold" id="modalCategoryName">-</div></div>
                        <div class="text-end small"><div>Reguler: <strong id="modalRegularRate">Rp 0</strong>/jam</div><div class="text-success">Member: <strong id="modalMemberRate">Rp 0</strong>/jam</div></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="customer_type" id="customerTypeGuest" value="guest" data-customer-type-toggle {{ old('customer_type', 'guest') === 'guest' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary" for="customerTypeGuest"><i class="bi bi-person me-1"></i> Tamu / Reguler</label>
                            <input type="radio" class="btn-check" name="customer_type" id="customerTypeMember" value="member" data-customer-type-toggle {{ old('customer_type') === 'member' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary" for="customerTypeMember"><i class="bi bi-person-check me-1"></i> Member Terdaftar</label>
                        </div>
                    </div>
                    <div class="mb-3" id="guestCustomerField">
                        <label for="inputCustomerName" class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" id="inputCustomerName" name="customer_name" value="{{ old('customer_name') }}" class="form-control @error('customer_name') is-invalid @enderror" maxlength="100" placeholder="Masukkan nama pelanggan tamu">
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3 d-none" id="memberCustomerField">
                        <label for="selectMemberId" class="form-label fw-semibold">Pilih Akun Member <span class="text-danger">*</span></label>
                        <select id="selectMemberId" name="member_id" class="form-select @error('member_id') is-invalid @enderror">
                            <option value="">-- Pilih Member --</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ (string) old('member_id') === (string) $member->id ? 'selected' : '' }}>{{ $member->name }} ({{ $member->phone ?? $member->email }})</option>
                            @endforeach
                        </select>
                        @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Mode Billing <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="billing_type" id="billingTypeOpen" value="open" data-billing-type-toggle {{ old('billing_type', 'open') === 'open' ? 'checked' : '' }}>
                            <label class="btn btn-outline-dark" for="billingTypeOpen"><i class="bi bi-stopwatch me-1"></i> Open Billing (Per Jam)</label>
                            <input type="radio" class="btn-check" name="billing_type" id="billingTypePackage" value="package" data-billing-type-toggle {{ old('billing_type') === 'package' ? 'checked' : '' }}>
                            <label class="btn btn-outline-dark" for="billingTypePackage"><i class="bi bi-box-seam me-1"></i> Paket Waktu</label>
                        </div>
                    </div>
                    <div class="alert alert-info small mb-0" id="openBillingInfo"><i class="bi bi-info-circle me-1"></i> Biaya dihitung otomatis saat checkout (minimal tagihan 15 menit, pembulatan ke atas kelipatan Rp 500).</div>
                    <div class="d-none" id="packageBillingField">
                        <label for="selectBillingPackage" class="form-label fw-semibold">Pilih Paket Billing <span class="text-danger">*</span></label>
                        <select id="selectBillingPackage" name="billing_package_id" class="form-select @error('billing_package_id') is-invalid @enderror">
                            <option value="">-- Pilih Paket --</option>
                        </select>
                        @error('billing_package_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" id="packageEmptyNotice"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-play-fill me-1"></i> Mulai Sesi Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script id="billing-packages-data" type="application/json">@json($packagesByCategory)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/billing-index.js') }}"></script>
@endpush
