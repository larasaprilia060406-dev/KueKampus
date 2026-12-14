@extends('admin.layouts.app')

@section('title', 'Manajemen Pesanan')

@push('styles')
<style>
    .orders-wrapper {
        width: 100%;
    }

    .page-description {
        color: #806f63;
        margin-bottom: 25px;
    }

    .table-wrapper {
        background: #ffffff;
        border: 1px solid #eee3d8;
        border-radius: 12px;
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .orders-table th,
    .orders-table td {
        padding: 16px 18px;
        text-align: left;
        border-bottom: 1px solid #eee5de;
    }

    .orders-table th {
        background: #f8e9dc;
        color: #49352b;
        font-weight: 600;
        white-space: nowrap;
    }

    .orders-table tbody tr:hover {
        background: #fffaf5;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #f3e8dc;
        color: #75452e;
        white-space: nowrap;
    }

    .btn-detail {
        display: inline-block;
        background: #75452e;
        color: #ffffff;
        padding: 8px 15px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background 0.2s;
    }

    .btn-detail:hover {
        background: #49352b;
    }

    .empty-state {
        text-align: center !important;
        color: #806f63;
        padding: 35px !important;
    }

    @media (max-width: 768px) {
        .orders-table th,
        .orders-table td {
            padding: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="orders-wrapper">

    <p class="page-description">
        Kelola dan pantau seluruh pesanan pelanggan KueKampus.id.
    </p>

    <div class="table-wrapper">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $index => $order)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $order->order_number }}
                        </td>

                        <td>
                            {{ $order->user->name ?? 'Pengguna tidak ditemukan' }}
                        </td>

                        <td>
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="status">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>

                        <td>
                            <span class="status">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.orders.show', $order->id) }}"
                                class="btn-detail"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada pesanan pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
