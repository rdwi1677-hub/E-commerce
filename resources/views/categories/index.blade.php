@extends('layouts.app') 
{{-- Asumsikan Anda memiliki layout dasar --}}

@section('content')
<div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 text-dark"><i class="fas fa-sitemap me-2"></i> Manajemen Kategori Toko</h2>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Tambah Kategori Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th scope="col" style="width: 5%;"></th>
                        <th scope="col" style="width: 30%;">Nama Kategori</th>
                        <th scope="col" style="width: 30%;">Induk Kategori</th>
                        <th scope="col" style="width: 25%;">Slug</th>
                        <th scope="col" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($category->parent_id)
                                    — {{ $category->name }}
                                @else
                                    <strong>{{ $category->name }}</strong>
                                @endif
                            </td>
                            <td>
                                @if ($category->parent)
                                    {{ $category->parent->name }}
                                @else
                                    <span class="text-muted">Kategori Utama</span>
                                @endif
                            </td>
                            <td>{{ $category->slug }}</td>
                            <td>
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-info text-white">Edit</a>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Pastikan tidak ada produk atau subkategori di dalamnya.')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada kategori yang ditambahkan.</td>
                        </tr>
                    @endforelse
               