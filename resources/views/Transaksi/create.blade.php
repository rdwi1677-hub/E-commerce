@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

@section('content')
<div class="container mt-4">

    <h3 class="fw-bold mb-3">Buat Transaksi Baru</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Customer</label>
                    <input type="text" class="form-control" name="nama_customer" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Total Sebelum Diskon</label>
                    <input type="number" class="form-control" name="before_discount" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Diskon</label>
                    <select class="form-control" name="jenis_discount">
                        <option value="rupiah">Rupiah</option>
                        <option value="persen">Persen</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nominal Diskon</label>
                    <input type="number" class="form-control" name="discount" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">PPH</label>
                    <input type="number" class="form-control" name="pph" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Grand Total</label>
                    <input type="number" class="form-control" name="grand_total" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                    <select class="form-control" name="payment_method">
                        <option value="Cash">Cash</option>
                        <option value="Debit">Debit</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>

                <button class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Transaksi
                </button>

            </form>

        </div>
    </div>

</div>
@endsection