@extends('layouts.app')

@section('title', 'Edit Paket Billing')
@section('page-title', 'Edit Paket Billing')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="nz-card overflow-hidden">
                <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square text-warning"></i>
                        <span>Edit Paket: {{ $billingPackage->name }}</span>
                    </h2>
                    <a href="{{ route('billing-packages.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('billing-packages.update', $billingPackage) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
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
                                    <option
                                        value="{{ $category->id }}"
                                        data-rate="{{ $category->hourly_rate }}"
                                        {{ (string) old('pc_category_id', $billingPackage->pc_category_id) === (string) $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }} — Tarif Reguler: Rp {{ number_format($category->hourly_rate, 0, ',', '.') }} / jam
                                    </option>
                                @endforeach
                            </select>
                            @error('pc_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-secondary">
                                Nama Paket <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $billingPackage->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Paket 3 Jam Reguler, Paket Begadang VIP"
                                maxlength="100"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Nama paket harus unik per kategori PC.</div>
                        </div>

                        <div class="mb-3">
                            <label for="duration_minutes" class="form-label fw-semibold small text-secondary">
                                Durasi Paket (Menit) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group has-validation">
                                <input
                                    type="number"
                                    name="duration_minutes"
                                    id="duration_minutes"
                                    value="{{ old('duration_minutes', $billingPackage->duration_minutes) }}"
                                    class="form-control nz-mono @error('duration_minutes') is-invalid @enderror"
                                    placeholder="180"
                                    min="15"
                                    max="1440"
                                    required
                                >
                                <span class="input-group-text">menit</span>
                                @error('duration_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mt-2 d-flex flex-wrap gap-2">
                                <span class="text-secondary small me-1 align-self-center">Shortcut:</span>
                                @foreach([60 => '1 Jam', 120 => '2 Jam', 180 => '3 Jam', 300 => '5 Jam', 360 => '6 Jam', 720 => '12 Jam'] as $min => $label)
                                    <button
                                        type="button"
                                        class="nz-preset-chip"
                                        data-duration-minutes="{{ $min }}"
                                    >{{ $label }}</button>
                                @endforeach
                            </div>
                            <div id="duration_preview" class="form-text text-info fw-semibold nz-mono mt-1"></div>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold small text-secondary">
                                Harga Paket <span class="text-danger">*</span>
                            </label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    name="price"
                                    id="price"
                                    value="{{ old('price', $billingPackage->price) }}"
                                    class="form-control nz-mono @error('price') is-invalid @enderror"
                                    placeholder="13000"
                                    min="1000"
                                    step="500"
                                    required
                                >
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div id="price_preview" class="form-text mt-1"></div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="is_active"
                                    id="is_active"
                                    value="1"
                                    {{ old('is_active', $billingPackage->is_active ? '1' : '0') === '1' ? 'checked' : '' }}
                                >
                                <label class="form-check-label fw-semibold text-white" for="is_active">
                                    Paket Aktif Ditampilkan
                                </label>
                            </div>
                            <div class="form-text">Paket yang nonaktif tidak akan muncul sebagai pilihan saat membuat sesi billing baru.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top border-secondary border-opacity-25">
                            <a href="{{ route('billing-packages.index') }}" class="btn btn-light px-4">Batal</a>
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

@push('scripts')
    <script src="{{ asset('js/data-console.js') }}"></script>
@endpush
