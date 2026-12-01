@extends('layouts.app')

@section('title', 'Paket Billing')
@section('page-title', 'Manajemen Paket Billing')

@section('content')
    <div class="nz-card overflow-hidden" data-console-wrapper>
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam-fill text-info"></i>
                    <span>Daftar Paket Billing</span>
                </h2>
                <small class="text-secondary">Kelola paket durasi, harga paket, serta estimasi tarif per jam efektif.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="nz-count-badge" data-table-count>{{ $packages->count() }} data</span>
                <a href="{{ route('billing-packages.create') }}" class="btn btn-sm nz-btn-cyber px-3 py-2 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Paket Billing
                </a>
            </div>
        </div>

        <div class="nz-console-toolbar">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="nz-filter-pill is-active" data-table-filter="all">Semua</button>
                <button type="button" class="nz-filter-pill" data-table-filter="active">
                    <span class="nz-led-dot is-emerald"></span> Aktif
                </button>
                <button type="button" class="nz-filter-pill" data-table-filter="inactive">Nonaktif</button>
            </div>

            <div class="nz-input-group nz-console-search">
                <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Cari nama paket atau kategori PC..." data-table-search>
            </div>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4 nz-col-no">No</th>
                        <th>Nama Paket</th>
                        <th>Kategori PC</th>
                        <th>Durasi</th>
                        <th class="nz-col-price">Harga &amp; Tarif/Jam Efektif</th>
                        <th class="text-center nz-col-status">Status</th>
                        <th class="text-center pe-4 nz-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $index => $package)
                        @php
                            $hours = intdiv($package->duration_minutes, 60);
                            $mins  = $package->duration_minutes % 60;

                            $durationLabel = $package->duration_minutes . ' Menit';
                            if ($hours > 0 && $mins === 0) {
                                $durationLabel .= ' (' . $hours . ' Jam)';
                            } elseif ($hours > 0) {
                                $durationLabel .= ' (' . $hours . ' Jam ' . $mins . ' Mnt)';
                            }

                            $effectiveHourly = $package->duration_minutes > 0
                                ? round(($package->price / $package->duration_minutes) * 60)
                                : 0;

                            $saving = null;
                            if ($package->category && $package->category->hourly_rate > 0) {
                                $regularCostForDuration = round(($package->duration_minutes / 60) * $package->category->hourly_rate);
                                if ($package->price < $regularCostForDuration) {
                                    $saving = $regularCostForDuration - $package->price;
                                }
                            }

                            $isVip = str_contains(strtolower($package->category->name ?? ''), 'vip');
                            $statusKey = $package->is_active ? 'active' : 'inactive';
                            $searchHaystack = strtolower($package->name . ' ' . ($package->category->name ?? '') . ' ' . $durationLabel);
                        @endphp
                        <tr data-console-row data-filter-value="{{ $statusKey }}" data-search-text="{{ $searchHaystack }}">
                            <td class="ps-4 nz-mono text-secondary">{{ $packages->firstItem() + $index }}</td>
                            <td>
                                <span class="fw-bold text-white">{{ $package->name }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }} mb-1">
                                    {{ $package->category->name ?? '-' }}
                                </span>
                                @if($package->category)
                                    <div class="small nz-mono text-secondary">
                                        Reguler: Rp {{ number_format($package->category->hourly_rate, 0, ',', '.') }}/jam
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 nz-mono px-3 py-2">
                                    {{ $durationLabel }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold nz-mono text-white">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </div>
                                <div class="small nz-mono text-info">
                                    &approx; Rp {{ number_format($effectiveHourly, 0, ',', '.') }} / jam
                                </div>
                                @if($saving !== null && $saving > 0)
                                    <small class="text-success d-block">
                                        <i class="bi bi-arrow-down-circle-fill me-1"></i>Hemat Rp {{ number_format($saving, 0, ',', '.') }}
                                    </small>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('billing-packages.toggle', $package) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn btn-sm border-0 p-0"
                                        title="{{ $package->is_active ? 'Klik untuk Nonaktifkan' : 'Klik untuk Aktifkan' }}"
                                    >
                                        @if($package->is_active)
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                                <span class="nz-led-dot is-emerald"></span> Aktif
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary px-3 py-2">
                                                <i class="bi bi-dash-circle me-1"></i> Nonaktif
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="text-center pe-4">
                                <div class="nz-action-group">
                                    <a href="{{ route('billing-packages.edit', $package) }}" class="btn btn-outline-warning btn-sm" title="Edit Paket">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deletePackageModal"
                                        data-action="{{ route('billing-packages.destroy', $package) }}"
                                        data-name="{{ $package->name }}"
                                        title="Hapus Paket"
                                    >
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                Belum ada paket billing yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            Tidak ada paket billing yang cocok dengan filter atau kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($packages->hasPages())
            <div class="card-footer py-3 px-4">
                {{ $packages->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deletePackageModal" tabindex="-1" aria-labelledby="deletePackageModalLabel" aria-hidden="true" data-delete-modal>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger d-flex align-items-center gap-2" id="deletePackageModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Paket Billing</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deletePackageForm" method="POST" action="" data-delete-form>
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus paket <strong id="deletePackageName" class="text-danger" data-delete-name></strong>?
                        </p>
                        <div class="alert alert-warning d-flex align-items-start gap-2 small mb-0" role="alert">
                            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                            <div>
                                Paket yang sudah digunakan dalam transaksi billing tidak dapat dihapus.
                                Gunakan fitur <strong>Nonaktifkan</strong> jika paket tidak lagi ditawarkan.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Ya, Hapus Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
