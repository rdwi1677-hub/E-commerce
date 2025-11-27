@extends('layouts.app')
@section('title', 'Data Transaksi')
@section('content')

<div class="card shadow-sm">
    <div class="card-body">

        <form method="GET" class="row mb-3 align-items-end">

            {{-- Kolom Pencarian (ID / Nama Customer) --}}
            <div class="col-md-3">
                <label>Cari (ID/Customer)</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ID atau Nama Customer">
            </div>
            
            {{-- Kolom Tanggal Mulai --}}
            <div class="col-md-3">
                <label>Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>

            {{-- Kolom Tanggal Selesai --}}
            <div class="col-md-3">
                <label>Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>

            {{-- Tombol Filter --}}
            <div class="col-md-3">
                <button class="btn btn-primary w-100">Filter</button>
            </div>

        </form>
        @if($transaksi->count() > 0)
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Customer</th>
                        <th>Total (Setelah Diskon)</th>
                        <th>Metode</th>
                        <th>Diskon</th>
                        <th>Jenis Diskon</th>
                        <th>Total Sebelum Diskon</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi as $trx)
                    <tr>
                        <td>{{ $trx->id }}</td>
                        <td>{{ $trx->nama_customer }}</td>
                        <td>Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                        <td>{{ $trx->payment_method }}</td>
                        <td>Rp {{ number_format($trx->discount, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($trx->jenis_discount) }}</td>
                        <td>Rp {{ number_format($trx->before_discount, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->created_at)->format('d-m-Y H:i') }}</td>
                        {{-- Kolom Aksi --}}
                        <td>
                            <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-info btn-sm">Detail</a>
                            
                            <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">Hapus</button>
                            </form>
                        </td>
                        {{-- Kolom Status --}}
                        <td>
                            @if ($trx->is_successful ?? true)
                                <span class="badge bg-success">Sukses</span>
                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

            @else
                <p class="text-center">Belum ada transaksi</p>
            @endif

        </div>
    </div>

</div>

@endsection