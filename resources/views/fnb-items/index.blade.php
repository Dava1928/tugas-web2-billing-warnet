@extends('layouts.app')

@section('title', 'Menu F&B')
@section('page-title', 'Manajemen Menu Kantin F&B')

@section('content')
    {{-- Banner stok menipis --}}
    @if($lowStockCount > 0)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                Terdapat <strong>{{ $lowStockCount }} menu</strong> dengan stok menipis (&le;&nbsp;5&nbsp;porsi).
                Segera lakukan restok agar tidak kehabisan saat pelanggan memesan.
            </div>
        </div>
    @endif

    <div class="nz-card overflow-hidden" data-console-wrapper>
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-cup-hot-fill text-warning"></i>
                    <span>Daftar Menu Kantin F&amp;B</span>
                </h2>
                <small class="text-secondary">Kelola menu makanan, minuman, dan snack beserta pantauan kapasitas stok.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="nz-count-badge" data-table-count>{{ $items->count() }} data</span>
                <a href="{{ route('fnb-items.create') }}" class="btn btn-sm nz-btn-cyber px-3 py-2 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Menu F&amp;B
                </a>
            </div>
        </div>

        <div class="nz-console-toolbar">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="nz-filter-pill is-active" data-table-filter="all">Semua</button>
                <button type="button" class="nz-filter-pill" data-table-filter="makanan">Makanan</button>
                <button type="button" class="nz-filter-pill" data-table-filter="minuman">Minuman</button>
                <button type="button" class="nz-filter-pill" data-table-filter="snack">Snack</button>
            </div>

            <div class="nz-input-group nz-console-search">
                <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Cari nama menu atau kategori..." data-table-search>
            </div>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4 nz-col-no">No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="nz-col-price">Harga Satuan</th>
                        <th class="nz-col-status">Status Stok</th>
                        <th class="text-center pe-4 nz-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                        @php
                            $searchHaystack = strtolower($item->name . ' ' . $item->category);
                        @endphp
                        <tr data-console-row data-filter-value="{{ $item->category }}" data-search-text="{{ $searchHaystack }}">
                            <td class="ps-4 nz-mono text-secondary">{{ $items->firstItem() + $index }}</td>
                            <td class="fw-bold text-white">{{ $item->name }}</td>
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
                            <td class="fw-bold nz-mono text-white">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($item->stock === 0)
                                    <span class="nz-stock-badge is-empty">
                                        <span class="nz-led-dot is-crimson"></span>
                                        <span>Habis (0)</span>
                                    </span>
                                @elseif($item->stock <= 10)
                                    <span class="nz-stock-badge is-low">
                                        <span class="nz-led-dot is-amber"></span>
                                        <span>Menipis ({{ $item->stock }})</span>
                                    </span>
                                @else
                                    <span class="nz-stock-badge is-healthy">
                                        <span class="nz-led-dot is-emerald"></span>
                                        <span>Stok Aman ({{ $item->stock }})</span>
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="nz-action-group">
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
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-cup-hot fs-2 d-block mb-2"></i>
                                Belum ada menu F&amp;B yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="6" class="text-center py-4 text-secondary">
                            Tidak ada menu F&amp;B yang cocok dengan filter atau kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="card-footer py-3 px-4">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="deleteFnbModal" tabindex="-1" aria-labelledby="deleteFnbModalLabel" aria-hidden="true" data-delete-modal>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger d-flex align-items-center gap-2" id="deleteFnbModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Menu F&amp;B</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteFnbForm" method="POST" action="" data-delete-form>
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus menu <strong id="deleteFnbName" class="text-danger" data-delete-name></strong>?
                        </p>
                        <small class="text-secondary">
                            Menu yang sudah pernah dipesan dalam transaksi tidak dapat dihapus.
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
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
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
