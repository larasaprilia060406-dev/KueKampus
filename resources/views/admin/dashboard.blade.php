@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .welcome-section {
        margin-bottom: 28px;
    }

    .welcome-section h1 {
        font-size: 26px;
        font-weight: bold;
        color: #49352b;
    }

    .welcome-section p {
        color: #806d61;
        font-size: 14px;
        margin-top: 8px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        border: 1px solid #f0e4da;
        border-radius: 10px;
        padding: 23px;
    }

    .stat-label {
        color: #806d61;
        font-size: 14px;
    }

    .stat-value {
        color: #75452e;
        font-size: 30px;
        font-weight: bold;
        margin-top: 12px;
    }

    .stat-description {
        color: #a09186;
        font-size: 12px;
        margin-top: 8px;
    }

    .section-title {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .management-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .management-card {
        display: block;
        background: white;
        border: 1px solid #f0e4da;
        border-radius: 10px;
        padding: 24px;
        text-decoration: none;
        color: #49352b;
        transition: 0.2s;
    }

    .management-card:hover {
        border-color: #c98f69;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(73, 53, 43, 0.08);
    }

    .management-card h3 {
        font-size: 17px;
        font-weight: bold;
    }

    .management-card p {
        color: #806d61;
        font-size: 13px;
        margin-top: 10px;
        line-height: 1.6;
    }

    .card-link {
        color: #9a5938;
        font-weight: bold;
        font-size: 13px;
        margin-top: 20px;
    }

    .information-card {
        background: #f5e6d9;
        border-radius: 10px;
        padding: 24px;
    }

    .information-card h2 {
        font-size: 17px;
        font-weight: bold;
    }

    .information-card p {
        color: #80685a;
        font-size: 13px;
        margin-top: 10px;
        line-height: 1.7;
    }

    @media (max-width: 1000px) {
        .stats-grid,
        .management-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .stats-grid,
        .management-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="welcome-section">
    <h1>Selamat Datang, Admin!</h1>
    <p>
        Kelola produk, kategori, dan pesanan pelanggan melalui dashboard ini.
    </p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <p class="stat-label">Total Pesanan</p>
        <h3 class="stat-value">{{ $totalOrders }}</h3>
        <p class="stat-description">Seluruh pesanan pelanggan</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Total Produk</p>
        <h3 class="stat-value">{{ $totalProducts }}</h3>
        <p class="stat-description">Produk yang tersedia</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Total Kategori</p>
        <h3 class="stat-value">{{ $totalCategories }}</h3>
        <p class="stat-description">Kategori produk</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Pesanan Menunggu</p>
        <h3 class="stat-value" style="color: #c47b42;">
            {{ $pendingOrders }}
        </h3>
        <p class="stat-description">Pesanan berstatus pending</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Transaksi Berhasil</p>
        <h3 class="stat-value">{{ $totalTransactions }}</h3>
        <p class="stat-description">
            Pesanan dengan pembayaran berhasil
        </p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Total Pendapatan</p>
        <h3 class="stat-value">
            Rp{{ number_format($totalRevenue, 0, ',', '.') }}
        </h3>
        <p class="stat-description">
            Dari seluruh transaksi berhasil
        </p>
    </div>

</div>

<h2 class="section-title">Pengelolaan Toko</h2>

<div class="management-grid">

    <a href="{{ route('products.index') }}" class="management-card">
        <h3>Manajemen Produk</h3>
        <p>
            Tambah, ubah, dan hapus data produk kue.
        </p>
        <div class="card-link">Buka Pengelolaan →</div>
    </a>

    <a href="{{ route('categories.index') }}" class="management-card">
        <h3>Manajemen Kategori</h3>
        <p>
            Atur kategori untuk mengelompokkan produk.
        </p>
        <div class="card-link">Buka Pengelolaan →</div>
    </a>

    <a href="{{ route('admin.orders.index') }}" class="management-card">
        <h3>Manajemen Pesanan</h3>
        <p>
            Lihat detail pesanan dan perbarui status pengiriman.
        </p>
        <div class="card-link">Buka Pengelolaan →</div>
    </a>

</div>

<div class="information-card">
    <h2>Informasi Dashboard</h2>
    <p>
        Dashboard ini digunakan administrator untuk mengelola
        data produk, kategori, dan pesanan pada platform
        e-commerce KueKampus.id.
    </p>
</div>

@endsection
