@extends('layouts.app')

@section('title', 'Manajemen Operator')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Akun Operator</h4>
            <p class="text-muted mb-0">Kelola akun operator kasir yang bertugas menangani sesi billing warnet.</p>
        </div>
        <div>
            <a href="{{ route('operators.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Operator
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('operators.index') }}" method="GET" class="row g-2 align-items-center">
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
                        <a href="{{ route('operators.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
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
                            <th>Nama Operator</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th class="text-center">Total Sesi Ditangani</th>
                            <th>Terdaftar Sejak</th>
                            <th class="text-end pe-4" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($operators as $index => $operator)
                            <tr>
                                <td class="ps-4 text-muted">{{ $operators->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $operator->name }}</div>
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                        Operator
                                    </span>
                                </td>
                                <td>{{ $operator->email }}</td>
                                <td>{{ $operator->phone ?: '-' }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                                        {{ number_format($operator->operated_sessions_count) }} sesi
                                    </span>
                                </td>
                                <td>{{ $operator->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('operators.edit', $operator) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit Operator">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="{{ route('operators.destroy', $operator) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun operator {{ addslashes($operator->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus Operator"
                                                    @if ($operator->id === auth()->id() || $operator->operated_sessions_count > 0) disabled @endif>
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                                    @if ($search !== '')
                                        Tidak ada akun operator yang sesuai dengan kata kunci "<strong>{{ $search }}</strong>".
                                    @else
                                        Belum ada data akun operator. Klik tombol <strong>Tambah Operator</strong> untuk menambahkan.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($operators->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $operators->firstItem() }}–{{ $operators->lastItem() }} dari {{ $operators->total() }} operator
                    </small>
                    <div>
                        {{ $operators->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
