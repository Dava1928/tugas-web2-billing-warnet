@extends('layouts.app')

@section('title', 'Menu F&B')
@section('page-title', 'Manajemen Menu Kantin F&B')

@section('content')
    {{-- Banner stok menipis --}}
    @if($lowStockCount > 0)
        <div class="alert alert-warning d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                Terdapat <strong>{{ $lowStockCount }} menu</strong> dengan stok menipis (&le;&nbsp;5&nbsp;porsi).
                Segera lakukan restok agar tidak kehabisan saat pelanggan memesan.
            </div>
        </div>
    @endif

    {{-- Kartu Pencarian & Filter --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form action="{{ route('fnb-items.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label fw-semibold small text-muted">Cari Nama Menu</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search text-secondary"></i></span>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Ketik nama menu..."
                        >
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="category" class="form-label fw-semibold small text-muted">Filter Kategori</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="makanan"  {{ request('category') === 'makanan'  ? 'selected' : '' }}>Makanan</option>
                        <option value="minuman"  {{ request('category') === 'minuman'  ? 'selected' : '' }}>Minuman</option>
                        <option value="snack"    {{ request('category') === 'snack'    ? 'selected' : '' }}>Snack</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-check mb-1">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="low_stock"
                            id="low_stock"
                            value="1"
                            {{ request('low_stock') ? 'checked' : '' }}
                        >
                        <label class="form-check-label small fw-semibold text-warning" for="low_stock">
                            Stok Menipis (&le;&nbsp;5)
                        </label>
                    </div>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('fnb-items.index') }}" class="btn btn-outline-secondary px-3 d-flex align-items-center gap-1">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Menu F&B --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-cup-hot-fill text-primary"></i>
                    <span>Daftar Menu Kantin F&amp;B</span>
                </h2>
                <small class="text-muted">Kelola menu makanan, minuman, dan snack yang tersedia di kantin warnet.</small>
            </div>
            <a href="{{ route('fnb-items.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3 py-2">
                <i class="bi bi-plus-lg"></i>
                <span>+ Tambah Menu F&amp;B</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 55px;">No</th>
                            <th>Nama Menu</th>
                            <th style="width: 140px;">Kategori</th>
                            <th style="width: 160px;">Harga Satuan</th>
                            <th style="width: 190px;">Sisa Stok</th>
                            <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted">{{ $items->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">{{ $item->name }}</td>
                                <td>
                                    @if($item->category === 'makanan')
                                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                            <i class="bi bi-egg-fried me-1"></i> Makanan
                                        </span>
                                    @elseif($item->category === 'minuman')
                                        <span class="badge rounded-pill bg-info text-dark px-3 py-2">
                                            <i class="bi bi-cup-straw me-1"></i> Minuman
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary px-3 py-2">
                                            <i class="bi bi-bag me-1"></i> Snack
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-semibold">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($item->stock === 0)
                                        <span class="badge rounded-pill bg-danger px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i> Stok Habis
                                        </span>
                                    @elseif($item->stock <= 5)
                                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                            <i class="bi bi-exclamation-triangle me-1"></i> Menipis ({{ $item->stock }})
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-success px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i> Tersedia ({{ $item->stock }})
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('fnb-items.edit', $item) }}" class="btn btn-outline-warning btn-sm" title="Edit Menu">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteFnbModal"
                                            data-action="{{ route('fnb-items.destroy', $item) }}"
                                            data-name="{{ $item->name }}"
                                            title="Hapus Menu"
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-cup-hot fs-2 d-block mb-2"></i>
                                    Belum ada menu F&amp;B yang sesuai filter atau terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($items->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="deleteFnbModal" tabindex="-1" aria-labelledby="deleteFnbModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="deleteFnbModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Menu F&amp;B</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteFnbForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus menu <strong id="deleteFnbName" class="text-danger"></strong>?
                        </p>
                        <small class="text-muted">
                            Menu yang sudah pernah dipesan dalam transaksi tidak dapat dihapus.
                        </small>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Ya, Hapus Menu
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
            const deleteFnbModal = document.getElementById('deleteFnbModal');
            const deleteFnbForm  = document.getElementById('deleteFnbForm');
            const deleteFnbName  = document.getElementById('deleteFnbName');

            if (deleteFnbModal) {
                deleteFnbModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    deleteFnbForm.setAttribute('action', button.getAttribute('data-action'));
                    deleteFnbName.textContent = button.getAttribute('data-name');
                });
            }
        });
    </script>
@endpush
