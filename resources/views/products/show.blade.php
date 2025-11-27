<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Detail Produk</h4>
            <a href="{{ route('product.index') }}" class="btn btn-light btn-sm">← Kembali</a>
        </div>

        <div class="card-body">

            {{-- Tampilkan gambar produk --}}
            <div class="text-center mb-4">
                @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="Gambar Produk" class="img-fluid rounded shadow" style="max-width: 300px;">
                @else
                    <img src="https://via.placeholder.com/300x200?text=Tidak+Ada+Gambar" class="img-fluid rounded shadow" alt="No Image">
                @endif
            </div>

            {{-- Tabel detail produk --}}
            <table class="table table-bordered align-middle">
                <tr>
                    <th width="25%">Nama Produk</th>
                    <td>{{ $product->name }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $product->description ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($product->price, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $product->stock }}</td>
                </tr>
                <tr>
                    <th>Dibuat Pada</th>
                    <td>{{ $product->created_at->format('d M Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Diperbarui Pada</th>
                    <td>{{ $product->updated_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning text-white">✏ Edit</a>

                <a href="{{ route('product.index') }}" class="btn btn-secondary">← Kembali</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>