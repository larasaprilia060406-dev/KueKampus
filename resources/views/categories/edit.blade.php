@extends('admin.layouts.app')

@section('title', 'Edit Kategori')

@push('styles')
<style>
    .category-form-wrapper {
        max-width: 850px;
    }

    .page-description {
        color: #806f63;
        margin-bottom: 25px;
    }

    .form-card {
        background: #ffffff;
        border: 1px solid #eee3d8;
        border-radius: 12px;
        padding: 28px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #49352b;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d9c9bb;
        border-radius: 7px;
        font-size: 14px;
        color: #49352b;
        background: #fffaf5;
        box-sizing: border-box;
        outline: none;
    }

    .form-control:focus {
        border-color: #75452e;
        box-shadow: 0 0 0 3px rgba(117, 69, 46, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .error-message {
        color: #b42318;
        font-size: 13px;
        margin-top: 6px;
    }

    .alert-error {
        background: #fcebea;
        color: #a83232;
        border: 1px solid #f5c6c6;
        border-radius: 8px;
        padding: 14px 18px;
        margin-bottom: 20px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 28px;
    }

    .btn-save {
        background: #75452e;
        color: white;
        border: none;
        padding: 11px 22px;
        border-radius: 7px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-save:hover {
        background: #49352b;
    }

    .btn-back {
        background: #f5e6d8;
        color: #75452e;
        padding: 11px 22px;
        border-radius: 7px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #ead5c2;
    }
</style>
@endpush

@section('content')
<div class="category-form-wrapper">

    <p class="page-description">
        Perbarui informasi kategori {{ $category->name }}.
    </p>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Kategori</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Masukkan nama kategori"
                    required
                >
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Kategori</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Masukkan deskripsi kategori"
                >{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('categories.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
