@extends('layouts.app')

@section('title', 'Data Member')
@section('page-title', 'Manajemen Member Arena')

@section('content')
    <div class="nz-card overflow-hidden" data-console-wrapper>
        <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge-fill text-info"></i>
                    <span>Daftar Member Warnet</span>
                </h2>
                <small class="text-secondary">Kelola akun pelanggan member untuk mendapatkan tarif khusus member arena.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="nz-count-badge" data-table-count>{{ $members->count() }} data</span>
                <a href="{{ route('members.create') }}" class="btn btn-sm nz-btn-cyber px-3 py-2 fw-semibold">
                    <i class="bi bi-person-plus-fill me-1"></i> Daftarkan Member Baru
                </a>
            </div>
        </div>

        <div class="nz-console-toolbar">
            <form action="{{ route('members.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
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
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive nz-table-console">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4 nz-col-no">No</th>
                        <th>Member</th>
                        <th>Kontak Email &amp; WA</th>
                        <th class="text-center">Total Sesi Bermain</th>
                        <th>Tanggal Bergabung</th>
                        <th class="text-end pe-4 nz-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $index => $member)
                        @php
                            $initials = collect(explode(' ', trim($member->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn (string $part) => strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                            $searchHaystack = strtolower($member->name . ' ' . $member->email . ' ' . ($member->phone ?? ''));
                        @endphp
                        <tr data-console-row data-filter-value="all" data-search-text="{{ $searchHaystack }}">
                            <td class="ps-4 nz-mono text-secondary">{{ $members->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="nz-avatar-chip is-member">{{ $initials ?: 'MB' }}</span>
                                    <div>
                                        <div class="fw-bold text-white">{{ $member->name }}</div>
                                        <span class="badge nz-badge-vip">VERIFIED MEMBER</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="nz-mono small text-white">{{ $member->email }}</div>
                                <div class="nz-mono small text-info">{{ $member->phone ?: '-' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2 nz-mono">
                                    {{ number_format($member->member_sessions_count) }} sesi
                                </span>
                            </td>
                            <td class="nz-mono small text-secondary">{{ $member->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                            <td class="text-end pe-4">
                                <div class="nz-action-group">
                                    <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-warning" title="Edit Member">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    @if (auth()->user()->role === 'admin')
                                        <form
                                            action="{{ route('members.destroy', $member) }}"
                                            method="POST"
                                            class="d-inline"
                                            data-confirm-message="Apakah Anda yakin ingin menghapus akun member {{ $member->name }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus Member"
                                                @if ($member->member_sessions_count > 0) disabled @endif
                                            >
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                @if ($search !== '')
                                    Tidak ada member yang cocok dengan kata kunci "<strong>{{ $search }}</strong>".
                                @else
                                    Belum ada pelanggan member yang terdaftar.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                    <tr class="d-none" data-table-empty>
                        <td colspan="6" class="text-center py-4 text-secondary">
                            Tidak ada akun member yang cocok dengan kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="card-footer py-3 px-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <small class="text-secondary">
                        Menampilkan {{ $members->firstItem() }}&ndash;{{ $members->lastItem() }} dari {{ $members->total() }} member
                    </small>
                    <div>
                        {{ $members->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
