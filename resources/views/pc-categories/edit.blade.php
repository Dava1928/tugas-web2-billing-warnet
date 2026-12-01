@extends('layouts.app')

@section('title', 'Edit Kategori PC')
@section('page-title', 'Edit Kategori PC')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="nz-card overflow-hidden">
                <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square text-warning"></i>
                        <span>Edit Kategori: {{ $pcCategory->name }}</span>
                    </h2>
                    <a href="{{ route('pc-categories.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('pc-categories.update', $pcCategory) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-secondary">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $pcCategory->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Reguler, VIP 240Hz, VVIP Streaming"
                                maxlength="100"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="hourly_rate" class="form-label fw-semibold small text-secondary">
                                    Tarif Reguler / Jam <span class="text-danger">*</span>
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        name="hourly_rate"
                                        id="hourly_rate"
                                        value="{{ old('hourly_rate', $pcCategory->hourly_rate) }}"
                                        class="form-control nz-mono @error('hourly_rate') is-invalid @enderror"
                                        placeholder="5000"
                                        min="1000"
                                        step="500"
                                        required
                                    >
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Minimal Rp 1.000 per jam untuk tamu umum.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="member_hourly_rate" class="form-label fw-semibold small text-secondary">
                                    Tarif Member / Jam <span class="text-secondary fw-normal">(Opsional)</span>
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        name="member_hourly_rate"
                                        id="member_hourly_rate"
                                        value="{{ old('member_hourly_rate', $pcCategory->member_hourly_rate) }}"
                                        class="form-control nz-mono @error('member_hourly_rate') is-invalid @enderror"
                                        placeholder="4000"
                                        min="500"
                                        step="500"
                                    >
                                    @error('member_hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">
                                    Boleh dikosongkan jika tidak ada diskon khusus member. Tidak boleh melebihi tarif reguler.
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold small text-secondary">
                                Deskripsi <span class="text-secondary fw-normal">(Opsional)</span>
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                rows="3"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Keterangan singkat spesifikasi atau fasilitas kategori PC ini..."
                                maxlength="500"
                            >{{ old('description', $pcCategory->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top border-secondary border-opacity-25">
                            <a href="{{ route('pc-categories.index') }}" class="btn btn-light px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn nz-btn-cyber px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
