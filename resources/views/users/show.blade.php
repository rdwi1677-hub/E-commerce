@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Detail User</h4>
        </div>
        <div class="card-body text-center">

            {{-- Foto Profil --}}
            @if (!empty($user->photo) && file_exists(public_path($user->photo)))
                <img src="{{ asset($user->photo) }}" alt="Foto {{ $user->name }}" 
                     class="img-thumbnail mb-3" style="max-width:180px;">
            @else
                <img src="https://via.placeholder.com/180?text=No+Photo" 
                     alt="No Photo" class="img-thumbnail mb-3" style="max-width:180px;">
            @endif

            {{-- Detail User --}}
            <table class="table table-bordered text-start">
                <tr>
                    <th style="width: 30%">Nama</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Tanggal Dibuat</th>
                    <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>{{ $user->updated_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
