@extends('layouts.app')

@section('title', 'Unit PC')
@section('page-title', 'Manajemen Unit PC')

@section('content')
    <!-- Kartu Filter -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form action="{{ route('computers.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="category" class="form-label fw-semibold small text-muted">Filter Kategori PC</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }} (Rp {{ number_format($category->hourly_rate, 0, ',', '.') }}/jam)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold small text-muted">Filter Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="in_use" {{ request('status') === 'in_use' ? 'selected' : '' }}>In Use</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-funnel"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('computers.index') }}" class="btn btn-outline-secondary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Unit PC -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-pc-display text-primary"></i>
                    <span>Daftar Unit PC</span>
                </h2>
                <small class="text-muted">Kelola unit komputer, spesifikasi hardware, kategori tarif, dan status ketersediaan.</small>
            </div>
            <a href="{{ route('computers.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3 py-2">
                <i class="bi bi-plus-lg"></i>
                <span>+ Tambah Unit PC</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 60px;">No</th>
                            <th>Nomor PC</th>
                            <th>Kategori &amp; Tarif/Jam</th>
                            <th>Spesifikasi Hardware</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($computers as $index => $computer)
                            <tr>
                                <td class="ps-4 text-muted">{{ $computers->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="bg-light border rounded p-2 text-primary d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-pc-display fs-6"></i>
                                        </span>
                                        <span class="fw-bold text-dark">{{ $computer->pc_number }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $computer->category->name ?? '-' }}</div>
                                    <small class="text-muted">
                                        Rp {{ number_format($computer->category->hourly_rate ?? 0, 0, ',', '.') }} / jam
                                    </small>
                                </td>
                                <td class="text-muted small" style="max-width: 340px;">
                                    {{ $computer->specs ?: '-' }}
                                </td>
                                <td class="text-center">
                                    @if($computer->status === 'available')
                                        <span class="badge rounded-pill bg-success px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i> Available
                                        </span>
                                    @elseif($computer->status === 'in_use')
                                        <span class="badge rounded-pill bg-primary px-3 py-2">
                                            <i class="bi bi-play-circle me-1"></i> In Use
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger px-3 py-2">
                                            <i class="bi bi-tools me-1"></i> Maintenance
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('computers.edit', $computer) }}" class="btn btn-outline-warning btn-sm" title="Edit Unit PC">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        @if($computer->status === 'in_use')
                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                disabled
                                                title="Unit PC sedang digunakan dan tidak dapat dihapus"
                                            >
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteComputerModal"
                                                data-action="{{ route('computers.destroy', $computer) }}"
                                                data-number="{{ $computer->pc_number }}"
                                                title="Hapus Unit PC"
                                            >
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-pc-display fs-2 d-block mb-2"></i>
                                    Belum ada unit PC yang sesuai dengan filter atau terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($computers->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $computers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteComputerModal" tabindex="-1" aria-labelledby="deleteComputerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="deleteComputerModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Unit PC</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteComputerForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus unit PC <strong id="deleteComputerNumber" class="text-danger"></strong>?
                        </p>
                        <small class="text-muted">
                            Unit PC yang sedang digunakan atau sudah memiliki riwayat transaksi billing tidak dapat dihapus.
                        </small>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Ya, Hapus Unit PC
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
            const deleteModal = document.getElementById('deleteComputerModal');
            const deleteForm = document.getElementById('deleteComputerForm');
            const deleteNumber = document.getElementById('deleteComputerNumber');

            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const action = button.getAttribute('data-action');
                    const number = button.getAttribute('data-number');

                    deleteForm.setAttribute('action', action);
                    deleteNumber.textContent = number;
                });
            }
        });
    </script>
@endpush
