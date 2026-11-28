@extends('layouts.app')

@section('title', 'Kategori PC')
@section('page-title', 'Manajemen Kategori PC')

@section('content')
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-tags-fill text-primary"></i>
                    <span>Daftar Kategori PC</span>
                </h2>
                <small class="text-muted">Kelola tarif per jam umum dan tarif khusus member untuk setiap kelas PC.</small>
            </div>
            <a href="{{ route('pc-categories.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3 py-2">
                <i class="bi bi-plus-lg"></i>
                <span>+ Tambah Kategori</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 60px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Tarif Reguler</th>
                            <th>Tarif Member</th>
                            <th class="text-center">Jumlah PC</th>
                            <th class="text-center">Jumlah Paket</th>
                            <th>Deskripsi</th>
                            <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $index => $category)
                            <tr>
                                <td class="ps-4 text-muted">{{ $categories->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-bold text-dark">{{ $category->name }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">
                                        Rp {{ number_format($category->hourly_rate, 0, ',', '.') }}
                                    </span>
                                    <span class="text-muted small">/ jam</span>
                                </td>
                                <td>
                                    @if(!is_null($category->member_hourly_rate))
                                        @php
                                            $discountPercent = $category->hourly_rate > 0
                                                ? round((($category->hourly_rate - $category->member_hourly_rate) / $category->hourly_rate) * 100)
                                                : 0;
                                        @endphp
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="fw-semibold text-success">
                                                Rp {{ number_format($category->member_hourly_rate, 0, ',', '.') }}
                                                <span class="text-muted fw-normal small">/ jam</span>
                                            </span>
                                            @if($discountPercent > 0)
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                    Hemat {{ $discountPercent }}%
                                                </span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                                    Hemat 0%
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted fst-italic small">Sama dengan reguler</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3">
                                        {{ $category->computers_count }} Unit
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-info bg-opacity-10 text-dark border border-info border-opacity-25 px-3">
                                        {{ $category->billing_packages_count }} Paket
                                    </span>
                                </td>
                                <td class="text-muted small" style="max-width: 260px;">
                                    {{ $category->description ?: '-' }}
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('pc-categories.edit', $category) }}" class="btn btn-outline-warning btn-sm" title="Edit Kategori">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm btn-delete-category"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCategoryModal"
                                            data-action="{{ route('pc-categories.destroy', $category) }}"
                                            data-name="{{ $category->name }}"
                                            title="Hapus Kategori"
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-tags fs-2 d-block mb-2"></i>
                                    Belum ada kategori PC yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="deleteCategoryModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Kategori</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteCategoryForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus kategori PC <strong id="deleteCategoryName" class="text-danger"></strong>?
                        </p>
                        <small class="text-muted">
                            Kategori yang masih digunakan oleh Unit PC atau Paket Billing tidak akan dapat dihapus.
                        </small>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Ya, Hapus Kategori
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
            const deleteModal = document.getElementById('deleteCategoryModal');
            const deleteForm = document.getElementById('deleteCategoryForm');
            const deleteName = document.getElementById('deleteCategoryName');

            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const action = button.getAttribute('data-action');
                    const name = button.getAttribute('data-name');

                    deleteForm.setAttribute('action', action);
                    deleteName.textContent = name;
                });
            }
        });
    </script>
@endpush
