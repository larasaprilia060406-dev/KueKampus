@extends('admin.layouts.app')

@section('title', 'Edit Produk')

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

    .form-card h2 {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-description {
        color: #806d61;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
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
        font-family: inherit;
        font-size: 14px;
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

    .help-text {
        display: block;
        color: #806d61;
        font-size: 12px;
        margin-top: 7px;
    }

    .current-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 1px solid #eadfd5;
        border-radius: 7px;
        display: block;
        margin-bottom: 14px;
    }

    .no-image {
        width: 150px;
        height: 100px;
        background: #f3e5d9;
        color: #806d61;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        font-size: 13px;
    }

    .alert-error {
        background: #fff0ed;
        border: 1px solid #edc9c2;
        color: #a12a20;
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #f0e5dc;
        padding-top: 22px;
        margin-top: 25px;
    }

    .btn {
        display: inline-block;
        padding: 11px 18px;
        border: none;
        border-radius: 7px;
        font-family: inherit;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        text-align: center;
        font-weight: 600;
    }

    .btn-save {
        background: #79543c;
        color: #fff;
    }

    .btn-save:hover {
        background: #62412e;
    }

    .btn-cancel {
        background: #f1e8de;
        color: #634b3c;
    }

    .btn-cancel:hover {
        background: #e9dbcd;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')

<a href="{{ route('products.index') }}" class="back-link">
    ← Kembali ke Manajemen Produk
</a>

<div class="form-heading">
    <p>Perbarui informasi produk KueKampus.id.</p>
</div>

<div class="form-card">

    <h2>Informasi Produk</h2>
    <p class="form-description">
        Ubah data produk pada formulir di bawah ini.
    </p>

    @if ($errors->any())
    <div class="alert-error">
        <strong>Periksa kembali data berikut:</strong>
        <ul style="margin: 8px 0 0 20px;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form
        action="{{ route('products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Produk *</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $product->name) }}"
                required>
        </div>

        <div class="form-group">
            <label for="category_id">Kategori *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp) *</label>
            <input
                type="number"
                id="price"
                name="price"
                min="0"
                step="1"
                value="{{ old('price', $product->price) }}"
                required>
        </div>

        <div class="form-group">
            <label for="stock">Stok Produk *</label>
            <input
                type="number"
                id="stock"
                name="stock"
                min="0"
                step="1"
                value="{{ old('stock', $product->stock) }}"
                required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Produk</label>
            <textarea
                id="description"
                name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Produk Saat Ini</label>

            @if ($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                class="current-image">
            @else
            <div class="no-image">Belum ada gambar</div>
            @endif

            <label for="image">Ganti Gambar (Opsional)</label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/*">

            <span class="help-text">
                Pilih gambar baru jika ingin mengganti gambar produk.
                Kosongkan jika tidak ingin menggantinya.
            </span>
        </div>

        <div class="form-actions">
            <a
                href="{{ route('products.index') }}"
                class="btn btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

@endsection