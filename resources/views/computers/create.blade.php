@extends('layouts.app')

@section('title', 'Tambah Unit PC')
@section('page-title', 'Tambah Unit PC')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="nz-card overflow-hidden">
                <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill text-info"></i>
                        <span>Form Tambah Unit PC</span>
                    </h2>
                    <a href="{{ route('computers.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('computers.store') }}" method="POST">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="pc_number" class="form-label fw-semibold small text-secondary">
                                    Nomor PC <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="pc_number"
                                    id="pc_number"
                                    value="{{ old('pc_number') }}"
                                    class="form-control nz-mono @error('pc_number') is-invalid @enderror"
                                    placeholder="Contoh: PC-06, VIP-04"
                                    maxlength="50"
                                    required
                                    autofocus
                                >
                                @error('pc_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="pc_category_id" class="form-label fw-semibold small text-secondary">
                                    Kategori PC <span class="text-danger">*</span>
                                </label>
                                <select
                                    name="pc_category_id"
                                    id="pc_category_id"
                                    class="form-select @error('pc_category_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Kategori PC --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (string) old('pc_category_id') === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }} (Rp {{ number_format($category->hourly_rate, 0, ',', '.') }} / jam)
                                        </option>
                                    @endforeach
                                </select>
                                @error('pc_category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="specs" class="form-label fw-semibold small text-secondary">
                                Spesifikasi Hardware <span class="text-danger">*</span>
                            </label>
                            <textarea
                                name="specs"
                                id="specs"
                                rows="3"
                                class="form-control @error('specs') is-invalid @enderror"
                                placeholder="Contoh: Intel Core i5-12400F, RTX 3060 12GB, RAM 16GB, Monitor 144Hz"
                                maxlength="500"
                                required
                            >{{ old('specs') }}</textarea>
                            @error('specs')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold small text-secondary">
                                Status Awal Unit PC <span class="text-danger">*</span>
                            </label>
                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>Available (Siap Digunakan)</option>
                                <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Maintenance (Dalam Perbaikan)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Status <strong>In Use</strong> diatur otomatis oleh sistem saat sesi billing dimulai.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top border-secondary border-opacity-25">
                            <a href="{{ route('computers.index') }}" class="btn btn-light px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn nz-btn-cyber px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Unit PC
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
