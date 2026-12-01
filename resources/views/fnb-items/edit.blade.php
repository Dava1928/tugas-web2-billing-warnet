@extends('layouts.app')

@section('title', 'Edit Menu F&B')
@section('page-title', 'Edit Menu F&B')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="nz-card overflow-hidden">
                <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square text-warning"></i>
                        <span>Edit Menu: {{ $fnbItem->name }}</span>
                    </h2>
                    <a href="{{ route('fnb-items.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('fnb-items.update', $fnbItem) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-secondary">
                                Nama Menu <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $fnbItem->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Indomie Goreng Telur, Es Teh Manis"
                                maxlength="100"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold small text-secondary">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select
                                name="category"
                                id="category"
                                class="form-select @error('category') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Kategori --</option>
                                <option value="makanan" {{ old('category', $fnbItem->category) === 'makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="minuman" {{ old('category', $fnbItem->category) === 'minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="snack"   {{ old('category', $fnbItem->category) === 'snack'   ? 'selected' : '' }}>Snack</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold small text-secondary">
                                Harga Satuan <span class="text-danger">*</span>
                            </label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    name="price"
                                    id="price"
                                    value="{{ old('price', $fnbItem->price) }}"
                                    class="form-control nz-mono @error('price') is-invalid @enderror"
                                    placeholder="12000"
                                    min="500"
                                    step="500"
                                    required
                                >
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Minimal Rp 500 per porsi/item.</div>
                        </div>

                        <div class="mb-4">
                            <label for="stock" class="form-label fw-semibold small text-secondary">
                                Stok Terkini <span class="text-danger">*</span>
                            </label>
                            <div class="input-group has-validation">
                                <input
                                    type="number"
                                    name="stock"
                                    id="stock"
                                    value="{{ old('stock', $fnbItem->stock) }}"
                                    class="form-control nz-mono @error('stock') is-invalid @enderror"
                                    placeholder="20"
                                    min="0"
                                    required
                                >
                                <span class="input-group-text">porsi / item</span>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text mb-2">
                                Isi <strong>0</strong> jika stok habis. Stok &le; 10 akan ditandai sebagai menipis.
                            </div>

                            @if($fnbItem->stock === 0)
                                <span class="nz-stock-badge is-empty">
                                    <span class="nz-led-dot is-crimson"></span>
                                    <span>Stok saat ini: Habis (0)</span>
                                </span>
                            @elseif($fnbItem->stock <= 10)
                                <span class="nz-stock-badge is-low">
                                    <span class="nz-led-dot is-amber"></span>
                                    <span>Stok saat ini: Menipis ({{ $fnbItem->stock }})</span>
                                </span>
                            @else
                                <span class="nz-stock-badge is-healthy">
                                    <span class="nz-led-dot is-emerald"></span>
                                    <span>Stok saat ini: Stok Aman ({{ $fnbItem->stock }})</span>
                                </span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top border-secondary border-opacity-25">
                            <a href="{{ route('fnb-items.index') }}" class="btn btn-light px-4">Batal</a>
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
