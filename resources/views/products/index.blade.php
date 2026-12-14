@extends('admin.layouts.app')

@section('title', 'Manajemen Produk')

@push('styles')
<style>
    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 25px;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #70594b;
        font-size: 14px;
    }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .total-info {
        color: #806d61;
        font-size: 14px;
    }

    .btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 5px;
        border: none;
        text-decoration: none;
        font-family: inherit;
        font-size: 14px;
        cursor: pointer;
        text-align: center;
    }

    .btn-add {
        background: #805039;
        color: white;
    }

    .btn-add:hover {
        background: #65402e;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .alert-success {
        background: #e8f4e8;
        border: 1px solid #c8e2c8;
        color: #28633a;
    }

    .alert-error {
        background: #fbe9e6;
        border: 1px solid #edc9c2;
        color: #923e32;
    }

    .table-wrapper {
        background: white;
        border: 1px solid #eadfd5;
        border-radius: 8px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        text-align: left;
    }

    thead {
        background: #f8e8dc;
    }

    th {
        color: #49352b;
        font-size: 13px;
        font-weight: bold;
        padding: 15px 12px;
        border-bottom: 1px solid #eadfd5;
        white-space: nowrap;
    }

    td {
        padding: 14px 12px;
        border-bottom: 1px solid #f0e5dc;
        font-size: 14px;
        vertical-align: middle;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    tbody tr:hover {
        background: #fffdfb;
    }

    .product-image,
    .no-image {
        width: 75px;
        height: 75px;
        border-radius: 6px;
    }

    .product-image {
        object-fit: cover;
        display: block;
        border: 1px solid #eadfd5;
    }

    .no-image {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3e5d9;
        color: #806d61;
        font-size: 11px;
        text-align: center;
        padding: 4px;
    }

    .product-name {
        font-weight: bold;
        color: #49352b;
        min-width: 140px;
    }

    .category-label {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        background: #f8e8dc;
        color: #805039;
        font-size: 12px;
        white-space: nowrap;
    }

    .price {
        color: #805039;
        font-weight: bold;
        white-space: nowrap;
    }

    .description {
        min-width: 180px;
        max-width: 300px;
        color: #70594b;
        overflow-wrap: anywhere;
    }

    .actions {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .actions form {
        margin: 0;
        width: 72px;
    }

    .actions .btn-edit,
    .actions .btn-delete {
        display: inline-flex;
        width: 72px;
        height: 44px;
        padding: 0;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 5px;
        font-family: inherit;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #f8e8dc;
        color: #805039;
    }

    .btn-edit:hover {
        background: #efd4c0;
    }

    .btn-delete {
        background: #fbe9e6;
        color: #923e32;
    }

    .btn-delete:hover {
        background: #f3d3cc;
    }

    .empty-state {
        text-align: center;
        padding: 35px 20px;
        color: #806d61;
    }

    @media (max-width: 600px) {
        .toolbar {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <strong>Periksa kembali data berikut:</strong>
        <ul style="margin: 8px 0 0 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="toolbar">
    <p class="total-info">
        Total {{ $products->count() }} produk terdaftar
    </p>

    <a href="{{ route('products.create') }}" class="btn btn-add">
        + Tambah Produk
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-image">
                        @else
                            <div class="no-image">
                                Gambar belum tersedia
                            </div>
                        @endif
                    </td>

                    <td class="product-name">
                        {{ $product->name }}
                    </td>

                    <td>
                        <span class="category-label">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </td>

                    <td class="price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td>{{ $product->stock }}</td>

                    <td class="description">
                        {{ $product->description ?? '-' }}
                    </td>

                    <td>
                        <div class="actions">
                            <a
                                href="{{ route('products.edit', $product->id) }}"
                                class="btn-edit">
                                Edit
                            </a>

                            <form
                                action="{{ route('products.destroy', $product->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Belum ada produk yang terdaftar.
                        Klik tombol Tambah Produk untuk menambahkan produk baru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
