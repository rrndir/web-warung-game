@extends('backend.v_layouts.app')

@section('content')
<style>
    .purchase-report-summary .card {
        border-left: 3px solid #e31b23;
    }

    .purchase-report-table td {
        vertical-align: middle !important;
    }

    .purchase-report-table ul {
        margin: 0;
        padding-left: 18px;
    }

    @media print {
        .preloader,
        .topbar,
        .left-sidebar,
        .page-breadcrumb,
        .report-filters,
        .report-pagination,
        .right-sidebar,
        .footer,
        .control-sidebar,
        .print-hide {
            display: none !important;
        }

        #main-wrapper,
        .page-wrapper,
        .container-fluid,
        .card,
        .card-body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        .purchase-report-summary .card {
            border: 1px solid #ccc !important;
        }

        .purchase-report-table {
            width: 100% !important;
            font-size: 10px;
        }

        .purchase-report-table thead {
            display: table-header-group;
        }

        .purchase-report-table tr {
            page-break-inside: avoid;
        }
    }
</style>

<div class="card">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h4 class="card-title mb-1">{{ $judul }}</h4>
                <p class="text-muted mb-0">Ringkasan pesanan dan produk yang dibeli setiap user.</p>
            </div>
            @if($printMode)
                <button type="button" class="btn btn-primary print-hide" onclick="window.print()">
                    <i class="mdi mdi-printer"></i> Cetak
                </button>
            @endif
        </div>

        @unless($printMode)
            <form class="report-filters row align-items-end mb-4" method="GET" action="{{ route('backend.laporan.formuser') }}">
                <div class="form-group col-md-3">
                    <label for="tanggal_awal">Dari tanggal</label>
                    <input class="form-control" type="date" id="tanggal_awal" name="tanggal_awal" value="{{ $filters['tanggal_awal'] ?? '' }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="tanggal_akhir">Sampai tanggal</label>
                    <input class="form-control" type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] ?? '' }}">
                </div>
                <div class="form-group col-md-6">
                    <button class="btn btn-primary" type="submit"><i class="mdi mdi-filter"></i> Tampilkan</button>
                    <a class="btn btn-secondary" href="{{ route('backend.laporan.formuser') }}">Reset</a>
                    <button class="btn btn-info" type="submit" form="print-purchase-report">
                        <i class="mdi mdi-printer"></i> Siapkan Cetak
                    </button>
                </div>
            </form>

            <form id="print-purchase-report" method="POST" action="{{ route('backend.laporan.cetakuser') }}">
                @csrf
                <input type="hidden" name="tanggal_awal" value="{{ $filters['tanggal_awal'] ?? '' }}">
                <input type="hidden" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] ?? '' }}">
            </form>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
        @endunless

        <div class="row purchase-report-summary mb-3">
            <div class="col-md-4">
                <div class="card mb-3"><div class="card-body">
                    <div class="text-muted">Total pesanan</div>
                    <h3 class="mb-0">{{ number_format($summary['orders'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3"><div class="card-body">
                    <div class="text-muted">User yang berbelanja</div>
                    <h3 class="mb-0">{{ number_format($summary['customers'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3"><div class="card-body">
                    <div class="text-muted">Pembayaran terkonfirmasi</div>
                    <h3 class="mb-0">Rp {{ number_format($summary['paid_total'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered purchase-report-table">
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Produk dibeli</th>
                        <th>Status pesanan</th>
                        <th>Pembayaran</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ optional($order->created_at)->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>
                                {{ $order->customer?->user?->nama ?? 'User tidak tersedia' }}<br>
                                <small class="text-muted">{{ $order->customer?->user?->email ?? '—' }}</small>
                            </td>
                            <td>
                                @if($order->orderItems->isNotEmpty())
                                    <ul>
                                        @foreach($order->orderItems as $item)
                                            <li>{{ $item->produk?->nama_produk ?? 'Produk dihapus' }} × {{ $item->quantity }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($order->payment_status ?? 'unknown')) }}</td>
                            <td class="text-right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Belum ada riwayat pembelian untuk periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(!$printMode)
            <div class="report-pagination">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
