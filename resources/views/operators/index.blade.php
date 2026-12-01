@extends('layouts.app')

@section('title', 'Manajemen Operator')
@section('page-title', 'Manajemen Akun Operator')

@section('content')
    <div class="nz-card overflow-hidden" data-console-wrapper>
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill text-info"></i>
                    <span>Daftar Operator Kasir</span>
                </h2>
                <small class="text-secondary">Kelola akun operator yang bertugas menangani sesi billing dan kantin warnet.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="nz-count-badge" data-table-count>{{ $operators->count() }} data</span>
                <a href="{{ route('operators.create') }}" class="btn btn-sm nz-btn-cyber px-3 py-2 fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Operator
                </a>
            </div>
        </div>

        <div class="nz-console-toolbar">
            <form action="{{ route('operators.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                <div class="nz-input-group nz-console-search">
                    <span class="nz-input-addon"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari nama, email, atau nomor HP..."
                        data-table-search
                    >
                </div>
                <button type="submit" class="btn btn-outline-info btn-sm">Cari Server</button>
                @if ($search !== '')
                    <a href="{{ route('operators.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4 nz-col-no">No</th>
                        <th>Operator</th>
                        <th>Email</th>
                        <th>Nomor Telepon</th>
                        <th class="text-center">Total Sesi Ditangani</th>
                        <th>Terdaftar Sejak</th>
                        <th class="text-end pe-4 nz-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($operators as $index => $operator)
                        @php
                            $initials = collect(explode(' ', trim($operator->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn (string $part) => strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                            $searchHaystack = strtolower($operator->name . ' ' . $operator->email . ' ' . ($operator->phone ?? ''));
                        @endphp
                        <tr data-console-row data-filter-value="all" data-search-text="{{ $searchHaystack }}">
                            <td class="ps-4 nz-mono text-secondary">{{ $operators->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="nz-avatar-chip is-operator">{{ $initials ?: 'OP' }}</span>
                                    <div>
                                        <div class="fw-bold text-white">{{ $operator->name }}</div>
                                        <span class="badge nz-role-operator">OPERATOR</span>
                                    </div>
                                </div>
                            </td>
                            <td class="nz-mono small text-secondary">{{ $operator->email }}</td>
                            <td class="nz-mono small text-white">{{ $operator->phone ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2 nz-mono">
                                    {{ number_format($operator->operated_sessions_count) }} sesi
                                </span>
                            </td>
                            <td class="nz-mono small text-secondary">{{ $operator->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                            <td class="text-end pe-4">
                                <div class="nz-action-group">
                                    <a href="{{ route('operators.edit', $operator) }}" class="btn btn-sm btn-outline-warning" title="Edit Operator">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('operators.destroy', $operator) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirm-message="Apakah Anda yakin ingin menghapus akun operator {{ $operator->name }}?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Operator"
                                            @if ($operator->id === auth()->id() || $operator->operated_sessions_count > 0) disabled @endif
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                                @if ($search !== '')
                                    Tidak ada akun operator yang sesuai dengan kata kunci "<strong>{{ $search }}</strong>".
                                @else
                                    Belum ada data akun operator. Klik tombol <strong>Tambah Operator</strong> untuk menambahkan.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            Tidak ada akun operator yang cocok dengan kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($operators->hasPages())
            <div class="card-footer py-3 px-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <small class="text-secondary">
                        Menampilkan {{ $operators->firstItem() }}&ndash;{{ $operators->lastItem() }} dari {{ $operators->total() }} operator
                    </small>
                    <div>
                        {{ $operators->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
