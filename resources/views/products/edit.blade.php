<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0 text-white">Edit Produk</h4>
        </div>
        <div class="card-body">

            {{-- Error validation --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tambahkan enctype agar bisa upload gambar --}}
            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control">
                </div>

                {{-- Tampilkan gambar lama jika ada --}}
                @if ($product->image)
                    <div class="mb-3">
                        <label class="form-label d-block">Gambar Lama:</label>
                        <img src="{{ asset($product->image) }}" alt="Gambar Produk" class="img-thumbnail mb-2" width="150">
                    </div>
                @endif

                {{-- Input untuk upload gambar baru --}}
                <div class="mb-3">
                    <label class="form-label">Gambar Baru (Opsional)</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('product.index') }}" class="btn btn-secondary">← Kembali</a>
                    <button type="submit" class="btn btn-warning text-white">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
</body>
</html>