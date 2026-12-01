@extends('layouts.app')

@section('title', 'Unit PC')
@section('page-title', 'Manajemen Unit Komputer')

@section('content')
    <div class="nz-card overflow-hidden" data-console-wrapper>
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-pc-display text-info"></i>
                    <span>Daftar Unit PC</span>
                </h2>
                <small class="text-secondary">Kelola unit komputer, spesifikasi hardware, kategori tarif, dan status ketersediaan.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="nz-count-badge" data-table-count>{{ $computers->count() }} data</span>
                <a href="{{ route('computers.create') }}" class="btn btn-sm nz-btn-cyber px-3 py-2 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Unit PC
                </a>
            </div>
        </div>

        <div class="nz-console-toolbar">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="nz-filter-pill is-active" data-table-filter="all">Semua</button>
                <button type="button" class="nz-filter-pill" data-table-filter="available">
                    <span class="nz-led-dot is-emerald"></span> Tersedia
                </button>
                <button type="button" class="nz-filter-pill" data-table-filter="in_use">
                    <span class="nz-led-dot is-cyan"></span> Digunakan
                </button>
                <button type="button" class="nz-filter-pill" data-table-filter="maintenance">
                    <span class="nz-led-dot is-amber"></span> Maintenance
                </button>
            </div>

            <div class="nz-input-group nz-console-search">
                <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Cari nomor PC, kategori, spek..." data-table-search>
            </div>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4 nz-col-no">No</th>
                        <th>Nomor PC</th>
                        <th>Kategori &amp; Tarif/Jam</th>
                        <th class="nz-col-specs">Spesifikasi Hardware</th>
                        <th class="text-center nz-col-status">Status</th>
                        <th class="text-center pe-4 nz-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($computers as $index => $computer)
                        @php
                            $isVip = str_contains(strtolower($computer->category->name ?? ''), 'vip');
                            $searchHaystack = strtolower($computer->pc_number . ' ' . ($computer->category->name ?? '') . ' ' . ($computer->specs ?? ''));
                        @endphp
                        <tr data-console-row data-filter-value="{{ $computer->status }}" data-search-text="{{ $searchHaystack }}">
                            <td class="ps-4 nz-mono text-secondary">{{ $computers->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($computer->status === 'available')
                                        <span class="nz-led-dot is-emerald"></span>
                                    @elseif($computer->status === 'in_use')
                                        <span class="nz-led-dot is-cyan"></span>
                                    @else
                                        <span class="nz-led-dot is-amber"></span>
                                    @endif
                                    <span class="fw-bold nz-mono text-white fs-6">{{ $computer->pc_number }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $isVip ? 'nz-badge-vip' : 'bg-secondary' }} mb-1">
                                    {{ $computer->category->name ?? '-' }}
                                </span>
                                <div class="small nz-mono text-secondary">
                                    Rp {{ number_format($computer->category->hourly_rate ?? 0, 0, ',', '.') }} / jam
                                </div>
                            </td>
                            <td>
                                <div class="nz-spec-text">{{ $computer->specs ?: '-' }}</div>
                            </td>
                            <td class="text-center">
                                @if($computer->status === 'available')
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                        <span class="nz-led-dot is-emerald"></span> Tersedia
                                    </span>
                                @elseif($computer->status === 'in_use')
                                    <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                        <span class="nz-led-dot is-cyan"></span> Digunakan
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 d-inline-flex align-items-center gap-2">
                                        <span class="nz-led-dot is-amber"></span> Maintenance
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="nz-action-group">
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
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-pc-display fs-2 d-block mb-2"></i>
                                Belum ada unit PC yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="6" class="text-center py-4 text-secondary">
                            Tidak ada unit PC yang cocok dengan filter atau kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($computers->hasPages())
            <div class="card-footer py-3 px-4">
                {{ $computers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteComputerModal" tabindex="-1" aria-labelledby="deleteComputerModalLabel" aria-hidden="true" data-delete-modal>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger d-flex align-items-center gap-2" id="deleteComputerModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Konfirmasi Hapus Unit PC</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteComputerForm" method="POST" action="" data-delete-form>
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-2">
                            Apakah Anda yakin ingin menghapus unit PC <strong id="deleteComputerNumber" class="text-danger nz-mono" data-delete-name></strong>?
                        </p>
                        <small class="text-secondary">
                            Unit PC yang sedang digunakan atau sudah memiliki riwayat transaksi billing tidak dapat dihapus.
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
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
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
