@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Edit User</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Foto profil saat ini --}}
                <div class="mb-3 text-center">
                    @if (!empty($user->photo) && file_exists(public_path($user->photo)))
                        <img id="photoPreview" src="{{ asset($user->photo) }}" alt="Foto {{ $user->name }}" class="img-thumbnail" style="max-width:160px;">
                    @else
                        <img id="photoPreview" src="https://via.placeholder.com/160?text=No+Photo" alt="No Photo" class="img-thumbnail" style="max-width:160px;">
                    @endif
                </div>

                {{-- Upload foto baru --}}
                <div class="mb-3">
                    <label for="photo" class="form-label">Foto Profil (opsional)</label>
                    <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                    @error('photo')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Format: JPG, PNG. Maks 2MB. Pilih file untuk mengganti foto.</div>
                </div>

                {{-- Opsi hapus foto --}}
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remove_photo" name="remove_photo" value="1">
                    <label class="form-check-label" for="remove_photo">Hapus foto saat menyimpan</label>
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru (opsional)</label>
                    <input type="password" name="password" id="password" class="form-control">
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script kecil untuk preview gambar sebelum upload --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoInput = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');

    if (!photoInput) return;

    photoInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File bukan gambar.');
            photoInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target.result;
        };
        reader.readAsDataURL(file);

        // Jika memilih file baru, hapus centang "remove_photo" otomatis
        const removeCheckbox = document.getElementById('remove_photo');
        if (removeCheckbox && removeCheckbox.checked) {
            removeCheckbox.checked = false;
        }
    });
});
</script>
@endpush

@endsection
