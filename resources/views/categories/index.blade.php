@extends('admin.layouts.app')

@section('title', 'Manajemen Kategori')

@push('styles')
<style>
    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading p {
        color: #806d61;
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

    .btn-add {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 6px;
        background: #805039;
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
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
        min-width: 650px;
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
        padding: 16px;
        border-bottom: 1px solid #eadfd5;
    }

    td {
        padding: 17px 16px;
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

    .category-name {
        font-weight: 600;
        color: #49352b;
    }

    .description {
        color: #806d61;
        max-width: 400px;
    }

    .actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .actions form {
        margin: 0;
    }

    .btn-edit,
    .btn-delete {
        display: inline-block;
        padding: 9px 15px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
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

<div class="page-heading">
    <p>Kelola kategori kue dan makanan rumahan KueKampus.id.</p>
</div>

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
        Total {{ $categories->count() }} kategori terdaftar
    </p>

    <a href="{{ route('categories.create') }}" class="btn-add">
        + Tambah Kategori
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td class="category-name">
                        {{ $category->name }}
                    </td>

                    <td class="description">
                        {{ $category->description ?? '-' }}
                    </td>

                    <td>
                        <div class="actions">
                            <a
                                href="{{ route('categories.edit', $category) }}"
                                class="btn-edit">
                                Edit
                            </a>

                            <form
                                action="{{ route('categories.destroy', $category) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                    <td colspan="4" class="empty-state">
                        Belum ada kategori yang terdaftar.
                        Klik Tambah Kategori untuk menambahkan kategori baru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
