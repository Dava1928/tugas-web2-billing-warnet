@extends('layouts.app')

@section('title', 'Paket Billing')
@section('page-title', 'Manajemen Paket Billing')

@section('content')
    <!-- Kartu Filter -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form action="{{ route('billing-packages.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="category" class="form-label fw-semibold small text-muted">Filter Kategori PC</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold small text-muted">Filter Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-funnel"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('billing-packages.index') }}" class="btn btn-outline-secondary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Paket Billing -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam-fill text-primary"></i>
                    <span>Daftar Paket Billing</span>
                </h2>
                <small class="text-muted">Kelola paket durasi dan harga yang ditawarkan kepada pelanggan.</small>
            </div>
            <a href="{{ route('billing-packages.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3 py-2">
                <i class="bi bi-plus-lg"></i>
                <span>+ Tambah Paket Billing</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 55px;">No</th>
                            <th>Nama Paket</th>
                            <th>Kategori PC</th>
                            <th>Durasi</th>
                            <th>Harga Paket</th>
                            <th class="text-center" style="width: 130px;">Status</th>
                            <th class="text-center pe-4" style="width: 170px;">Aksi</th>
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

                                $regularCostForDuration = 0;
                                $saving = null;
                                if ($package->category && $package->category->hourly_rate > 0) {
                                    $regularCostForDuration = round(($package->duration_minutes / 60) * $package->category->hourly_rate);
                                    if ($package->price < $regularCostForDuration) {
                                        $saving = $regularCostForDuration - $package->price;
                                    }
                                }
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted">{{ $packages->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $package->name }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $package->category->name ?? '-' }}</div>
                                    @if($package->category)
                                        <small class="text-muted">
                                            Tarif: Rp {{ number_format($package->category->hourly_rate, 0, ',', '.') }} / jam
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $durationLabel }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        Rp {{ number_format($package->price, 0, ',', '.') }}
                                    </div>
                                    @if($saving !== null && $saving > 0)
                                        <small class="text-success d-flex align-items-center gap-1">
                                            <i class="bi bi-arrow-down-circle-fill"></i>
                                            Hemat Rp {{ number_format($saving, 0, ',', '.') }} vs reguler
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
                                                <span class="badge rounded-pill bg-success px-3 py-2" style="cursor:pointer;">
                                                    <i class="bi bi-check-circle me-1"></i> Aktif
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary px-3 py-2" style="cursor:pointer;">
                                                    <i class="bi bi-dash-circle me-1"></i> Nonaktif
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex gap-1">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                    Belum ada paket billing yang sesuai filter atau terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($packages->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $packages->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deletePackageModal" tabindex="-1" aria-labelledby="deletePackageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="deletePackageModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Paket Billing</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deletePackageForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus paket <strong id="deletePackageName" class="text-danger"></strong>?
                        </p>
                        <div class="alert alert-warning d-flex align-items-start gap-2 small mb-0" role="alert">
                            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                            <div>
                                Paket yang sudah digunakan dalam transaksi billing tidak dapat dihapus.
                                Gunakan fitur <strong>Nonaktifkan</strong> jika paket tidak lagi ditawarkan.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteModal = document.getElementById('deletePackageModal');
            const deleteForm  = document.getElementById('deletePackageForm');
            const deleteName  = document.getElementById('deletePackageName');

            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    deleteForm.setAttribute('action', button.getAttribute('data-action'));
                    deleteName.textContent = button.getAttribute('data-name');
                });
            }
        });
    </script>
@endpush
