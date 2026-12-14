@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@push('styles')
.back-link,
.back-link:link,
.back-link:visited,
.back-link:hover,
.back-link:active,
.btn-back,
.btn-back:link,
.btn-back:visited,
.btn-back:hover,
.btn-back:active {
    color: #75452e !important;
    font-weight: 600 !important;
    text-decoration: none !important;
}

<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #75452e !important;
        text-decoration: none !important;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .back-link:hover {
        color: #49352b !important;
        text-decoration: underline !important;
    }

    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading h1 {
        font-size: 25px;
        font-weight: bold;
        margin-bottom: 6px;
    }

    .form-heading p {
        color: #806d61;
        font-size: 14px;
    }

    .form-card {
        background: #fff;
        padding: 30px;
        border: 1px solid #eadfd5;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(80, 52, 32, 0.04);
        max-width: 900px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
        color: #49352b;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dfd1c3;
        border-radius: 7px;
        background: #fff;
        color: #49352b;
        font-size: 14px;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #9b6b4c;
        box-shadow: 0 0 0 2px rgba(155, 107, 76, 0.12);
    }

    .form-group textarea {
        min-height: 110px;
        resize: vertical;
    }

    .hint {
        margin-top: 7px;
        color: #8a7768;
        font-size: 12px;
    }

    .error {
        color: #b42318;
        font-size: 13px;
        margin-top: 6px;
    }

    .alert {
        padding: 12px 15px;
        background: #fff0ed;
        border: 1px solid #edc9c2;
        color: #a12a20;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-block;
        padding: 11px 18px;
        border-radius: 7px;
        border: none;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
        font-weight: 600;
        font-family: inherit;
    }

    .btn-cancel {
        background: #f1e8de;
        color: #634b3c;
    }

    .btn-cancel:hover {
        background: #e9dbcd;
    }

    .btn-save {
        background: #79543c;
        color: white;
    }

    .btn-save:hover {
        background: #62412e;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 20px;
        }

        .form-heading h1 {
            font-size: 22px;
        }
    }
</style>
@endpush

@section('content')

<a href="{{ route('products.index') }}" class="back-link">
    ← Kembali ke Manajemen Produk
</a>

<div class="form-heading">
    <p>Tambahkan produk makanan rumahan baru ke KueKampus.id.</p>
</div>

<div class="form-card">

    @if ($errors->any())
    <div class="alert">
        <strong>Data belum berhasil disimpan.</strong>
        <ul style="margin: 8px 0 0 20px;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('products.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label for="name">Nama Produk *</label>
            <input type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Brownies Cokelat"
                required>
            @error('name')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Kategori *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
            @error('category_id')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp) *</label>
            <input type="number"
                id="price"
                name="price"
                value="{{ old('price') }}"
                min="0"
                step="1"
                placeholder="Contoh: 25000"
                required>
            @error('price')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stok Produk *</label>
            <input type="number"
                id="stock"
                name="stock"
                value="{{ old('stock') }}"
                min="0"
                step="1"
                placeholder="Masukkan jumlah stok"
                required>
            @error('stock')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Produk</label>
            <textarea id="description"
                name="description"
                placeholder="Jelaskan rasa, ukuran, bahan, atau keunggulan produk...">{{ old('description') }}</textarea>
            @error('description')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Foto Produk</label>
            <input type="file"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <p class="hint">
                Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
            </p>

            @error('image')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="actions">
            <a href="{{ route('products.index') }}" class="btn btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Produk
            </button>
        </div>

    </form>
</div>

@endsection