@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')

@push('styles')
<style>
    .order-detail-wrapper {
        width: 100%;
    }

    .page-description {
        color: #806f63;
        margin-bottom: 25px;
    }

    .back-link {
        display: inline-block;
        color: #75452e;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .back-link:hover {
        color: #49352b;
    }

    .detail-card {
        background: #ffffff;
        border: 1px solid #eee3d8;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .detail-card h2 {
        color: #49352b;
        font-size: 19px;
        margin-bottom: 20px;
    }

    .info-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 30px;
    }

    .info-item {
        line-height: 1.6;
        color: #806f63;
        overflow-wrap: anywhere;
    }

    .info-item strong {
        display: block;
        color: #49352b;
        margin-bottom: 4px;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #f3e8dc;
        color: #75452e;
        font-size: 13px;
        font-weight: 600;
    }

    .section-divider {
        border: 0;
        border-top: 1px solid #eee5de;
        margin: 25px 0;
    }

    .alert-success {
        background: #eaf6ed;
        color: #246b39;
        border: 1px solid #c9e8d0;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 18px;
    }

    .alert-error {
        color: #b42318;
        font-size: 13px;
        margin-top: 8px;
    }

    .status-form {
        display: flex;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
    }

    .form-control {
        padding: 11px 14px;
        border: 1px solid #d9c9bb;
        border-radius: 7px;
        background: #fffaf5;
        color: #49352b;
        font-size: 14px;
        min-width: 200px;
    }

    .form-control:focus {
        outline: none;
        border-color: #75452e;
        box-shadow: 0 0 0 3px rgba(117, 69, 46, 0.1);
    }

    .btn-save {
        padding: 11px 20px;
        background: #75452e;
        color: #ffffff;
        border: none;
        border-radius: 7px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-save:hover {
        background: #49352b;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .products-table th,
    .products-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee5de;
    }

    .products-table th {
        background: #f8e9dc;
        color: #49352b;
        font-weight: 600;
    }

    .products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .empty-state {
        text-align: center !important;
        color: #806f63;
        padding: 25px !important;
    }

    .total {
        text-align: right;
        color: #49352b;
        font-size: 17px;
        font-weight: 700;
        margin-top: 22px;
    }

    @media (max-width: 768px) {
        .info-list {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="order-detail-wrapper">

    <a href="{{ route('admin.orders.index') }}" class="back-link">
        &larr; Kembali ke Daftar Pesanan
    </a>

    <p class="page-description">
        Informasi lengkap dan pengelolaan pesanan pelanggan KueKampus.id.
    </p>

    <div class="detail-card">
        <h2>Informasi Pesanan</h2>

        <div class="info-list">
            <div class="info-item">
                <strong>Nomor Pesanan</strong>
                {{ $order->order_number }}
            </div>

            <div class="info-item">
                <strong>Nama Pelanggan</strong>
                {{ $order->user->name ?? 'Pengguna tidak ditemukan' }}
            </div>

            <div class="info-item">
                <strong>Email</strong>
                {{ $order->user->email ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Alamat Pengiriman</strong>
                {{ $order->shipping_address }}
            </div>

            <div class="info-item">
                <strong>Tanggal Pesanan</strong>
                {{ $order->created_at->format('d-m-Y H:i') }}
            </div>

            <div class="info-item">
                <strong>Status Pembayaran</strong>
                <span class="status">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>

            <div class="info-item">
                <strong>Status Pesanan Saat Ini</strong>
                <span class="status">
                    {{ ucfirst($order->order_status) }}
                </span>
            </div>
        </div>

        <hr class="section-divider">

        <h2>Perbarui Status Pesanan</h2>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form
            action="{{ route('admin.orders.updateStatus', $order->id) }}"
            method="POST"
            class="status-form"
        >
            @csrf
            @method('PATCH')

            <div>
                <select name="order_status" class="form-control" required>
                    <option value="processing"
                        {{ $order->order_status == 'processing' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="shipped"
                        {{ $order->order_status == 'shipped' ? 'selected' : '' }}>
                        Dikirim
                    </option>

                    <option value="completed"
                        {{ $order->order_status == 'completed' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="cancelled"
                        {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>

                @error('order_status')
                    <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-save">
                Simpan Status
            </button>
        </form>
    </div>

    <div class="detail-card">
        <h2>Produk yang Dipesan</h2>

        <div class="table-wrapper">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($order->orderItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->name ?? 'Produk tidak ditemukan' }}</td>
                            <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Tidak ada detail produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="total">
            Total Pesanan:
            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
        </p>
    </div>

</div>
@endsection
