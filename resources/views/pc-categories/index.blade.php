@extends('layouts.app')

@section('title', 'Kategori PC')
@section('page-title', 'Kategori PC & Skema Tarif')

@section('content')
    <div class="nz-card overflow-hidden" data-console-wrapper>
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-tags-fill text-info"></i>
                    <span>Daftar Kategori PC</span>
                </h2>
                <small class="text-secondary">Kelola tarif per jam reguler dan tarif khusus member untuk setiap kelas unit PC.</small>
            </div>
            <a href="{{ route('pc-categories.create') }}" class="btn btn-sm nz-btn-cyber px-3 py-2 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="nz-console-toolbar">
            <div class="nz-input-group nz-console-search">
                <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Cari nama kategori atau deskripsi..." data-table-search>
            </div>
            <span class="nz-count-badge" data-table-count>{{ $categories->count() }} data</span>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4 nz-col-no">No</th>
                        <th>Nama Kategori</th>
                        <th class="nz-col-price">Tarif Reguler</th>
                        <th>Tarif Member</th>
                        <th class="text-center">Jumlah PC</th>
                        <th class="text-center">Jumlah Paket</th>
                        <th class="nz-col-specs">Deskripsi</th>
                        <th class="text-center pe-4 nz-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        @php
                            $isVip = str_contains(strtolower($category->name), 'vip');
                            $searchHaystack = strtolower($category->name . ' ' . ($category->description ?? ''));
                        @endphp
                        <tr data-console-row data-filter-value="all" data-search-text="{{ $searchHaystack }}">
                            <td class="ps-4 nz-mono text-secondary">{{ $categories->firstItem() + $index }}</td>
                            <td>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }} px-3 py-2">
                                    {{ $category->name }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold nz-mono text-white">
                                    Rp {{ number_format($category->hourly_rate, 0, ',', '.') }}
                                </span>
                                <span class="text-secondary small">/ jam</span>
                            </td>
                            <td>
                                @if(!is_null($category->member_hourly_rate))
                                    @php
                                        $discountPercent = $category->hourly_rate > 0
                                            ? round((($category->hourly_rate - $category->member_hourly_rate) / $category->hourly_rate) * 100)
                                            : 0;
                                    @endphp
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="fw-bold nz-mono text-success">
                                            Rp {{ number_format($category->member_hourly_rate, 0, ',', '.') }}
                                            <span class="text-secondary fw-normal small">/ jam</span>
                                        </span>
                                        @if($discountPercent > 0)
                                            <span class="badge nz-badge-vip">Hemat {{ $discountPercent }}%</span>
                                        @else
                                            <span class="badge bg-secondary">Hemat 0%</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-secondary fst-italic small">Sama dengan reguler</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 nz-mono">
                                    {{ $category->computers_count }} Unit
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-secondary bg-opacity-25 text-white border border-secondary border-opacity-25 px-3 nz-mono">
                                    {{ $category->billing_packages_count }} Paket
                                </span>
                            </td>
                            <td>
                                <div class="nz-spec-text">{{ $category->description ?: '-' }}</div>
                            </td>
                            <td class="text-center pe-4">
                                <div class="nz-action-group">
                                    <a href="{{ route('pc-categories.edit', $category) }}" class="btn btn-outline-warning btn-sm" title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm"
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
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <i class="bi bi-tags fs-2 d-block mb-2"></i>
                                Belum ada kategori PC yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="8" class="text-center py-4 text-secondary">
                            Tidak ada kategori PC yang cocok dengan kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="card-footer py-3 px-4">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true" data-delete-modal>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger d-flex align-items-center gap-2" id="deleteCategoryModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Kategori</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteCategoryForm" method="POST" action="" data-delete-form>
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus kategori PC <strong id="deleteCategoryName" class="text-danger" data-delete-name></strong>?
                        </p>
                        <small class="text-secondary">
                            Kategori yang masih digunakan oleh Unit PC atau Paket Billing tidak akan dapat dihapus.
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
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
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
