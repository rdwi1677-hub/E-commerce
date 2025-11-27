@extends('layouts.app')

@section('content')

<style>
    /* Style khusus tampilan struk */
    .receipt-box {
        max-width: 480px;
        margin: auto;
        padding: 25px;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 0 10px rgba(0,0,0,0.08);
    }

    .receipt-header {
        text-align: center;
        margin-bottom: 15px;
    }

    .receipt-header h4 {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .line {
        border-bottom: 1px dashed #000;
        margin: 10px 0;
    }

    /* Hanya untuk print */
    @media print {
        .btn-print {
            display: none !important;
        }

        .receipt-box {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="container py-4">
    <div class="receipt-box">

        <!-- Header -->
        <div class="receipt-header">
            <h4>TOKO INVENSI</h4>
            <p>Jl. Contoh No. 123<br>Telp: 0812-3456-7890</p>
        </div>

        <div class="line"></div>

        <!-- Info Transaksi -->
        <div class="mb-2">
            <p><strong>Tanggal :</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>No. Struk :</strong> TRX-{{ $transaksi->id }}</p>
            <p><strong>Customer :</strong> {{ $transaksi->nama_customer ?? '-' }}</p>
        </div>

        <div class="line"></div>
        

        <!-- Produk -->
        <table class="table table-borderless table-sm">
            <tbody>
                @foreach($produkListByTransaksi as $item)
                <tr>
                    <td>
                        <strong>{{ $item->name ?? 'Produk Tidak Ada' }}</strong><br>
                        {{ $item->qty }} x Rp{{ number_format($item->price,0,',','.') }}
                    </td>
                    <td class="text-end">
                        Rp{{ number_format($item->subtotal,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="line"></div>

        <!-- Total -->
        <table class="table table-borderless table-sm">
            <tr>
                <td>Subtotal</td>
                <td class="text-end">Rp{{ number_format($transaksi->before_discount,0,',','.') }}</td>
            </tr>

            <tr>
                <td>Diskon</td>
                <td class="text-end">
                    @if($transaksi->jenis_discount == 'persen')
                        {{ $transaksi->discount }}%
                    @else
                        Rp{{ number_format($transaksi->discount,0,',','.') }}
                    @endif
                </td>
            </tr>
            <tr class="fw-bold">
                <td>Total Akhir</td>
                <td class="text-end">
                    Rp{{ number_format($transaksi->grand_total,0,',','.') }}
                </td>
            </tr>
        </table>

        <div class="line"></div>

        <!-- Footer -->
        <div class="text-center">
            <p>Terima kasih telah berbelanja!</p>
            <p class="text-muted" style="font-size: 13px;">
                Barang yang sudah dibeli tidak dapat dikembalikan.
            </p>
        </div>

        <div class="line"></div>

        <!-- Tombol Print -->
        <div class="text-center mt-3">
            <button onclick="window.print()" class="btn btn-primary btn-print">
                <i class="bi bi-printer"></i> Print Struk
            </button>
        </div>

    </div>
</div>

@endsection