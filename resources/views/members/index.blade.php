@extends('layouts.app')

@section('title', 'Data Member')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Member Warnet</h4>
            <p class="text-muted mb-0">Kelola akun pelanggan member untuk mendapatkan tarif khusus member.</p>
        </div>
        <div>
            <a href="{{ route('members.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus-fill me-1"></i> Daftarkan Member Baru
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('members.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control border-start-0"
                            placeholder="Cari nama, email, atau nomor HP..."
                        >
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 60px;">No</th>
                            <th>Nama Member</th>
                            <th>Email</th>
                            <th>Nomor Telepon / WA</th>
                            <th class="text-center">Total Sesi Bermain</th>
                            <th>Tanggal Bergabung</th>
                            <th class="text-end pe-4" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $index => $member)
                            <tr>
                                <td class="ps-4 text-muted">{{ $members->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $member->name }}</div>
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                        Member
                                    </span>
                                </td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->phone }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">
                                        {{ number_format($member->member_sessions_count) }} sesi
                                    </span>
                                </td>
                                <td>{{ $member->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('members.edit', $member) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit Member">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        @if (auth()->user()->role === 'admin')
                                            <form action="{{ route('members.destroy', $member) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun member {{ addslashes($member->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Hapus Member"
                                                        @if ($member->member_sessions_count > 0) disabled @endif>
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    @if ($search !== '')
                                        Tidak ada member yang cocok dengan kata kunci "<strong>{{ $search }}</strong>".
                                    @else
                                        Belum ada pelanggan member yang terdaftar.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($members->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $members->firstItem() }}–{{ $members->lastItem() }} dari {{ $members->total() }} member
                    </small>
                    <div>
                        {{ $members->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
