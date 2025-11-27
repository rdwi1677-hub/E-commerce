<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Produk Baru</h4>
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

            {{-- Tambahkan enctype agar bisa upload file --}}
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama produk">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control" placeholder="Masukkan harga">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" class="form-control" placeholder="Masukkan stok">
                </div>

                {{-- Input Stok --}}
       <div class="mb-3">
    {{-- PERUBAHAN: Label diubah menjadi 'Kategori' --}}
    <label for="category_id" class="form-label">Kategori:</label> 
    
    {{-- PERUBAHAN: Menggunakan tag <select> --}}
    <select name="category_id" 
            class="form-select @error('category_id') is-invalid @enderror" 
            id="category_id">
        
        <option value="">-- Pilih Kategori --</option>
        
        {{-- ASUMSI: $categories adalah koleksi data dari table kategori (ID, Nama Kategori) --}}
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{-- Mempertahankan nilai yang dipilih sebelumnya jika ada error validasi --}}
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                
                {{ $category->name }}
            </option>
        @endforeach
        
    </select>

                {{-- Input Gambar --}}
                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Format yang diperbolehkan: JPG, PNG, JPEG (maks 2MB)</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('product.index') }}" class="btn btn-secondary">← Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
</body>
</html>