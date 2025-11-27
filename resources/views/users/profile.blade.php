@extends('layouts.app')

@section('content')
<style>
    /* 🌟 Animasi lembut saat halaman dimuat */
    .fade-in {
        opacity: 0;
        transform: scale(0.95);
        animation: fadeInZoom 0.7s ease-in-out forwards;
    }

    @keyframes fadeInZoom {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Efek hover tombol */
    .btn-hover:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    /* Efek hover gambar profil */
    .profile-img {
        transition: transform 0.4s ease-in-out, box-shadow 0.3s ease-in-out;
    }
    .profile-img:hover {
        transform: scale(1.1) rotate(3deg);
        box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
    }
</style>

<div class="container py-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                {{-- Header dengan gradient --}}
                <div class="card-header bg-gradient text-white text-center py-4"
                     style="background: linear-gradient(135deg, #0dcaf0, #0d6efd);">
                    <h3 class="fw-bold mb-0">
                        <i class="bi bi-person-circle me-2"></i> Profil Pengguna
                    </h3>
                </div>

                {{-- Isi profil --}}
                <div class="card-body text-center p-5 bg-light">
                    {{-- Foto profil --}}
                    <div class="mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0D8ABC&color=fff&size=120"
                             alt="Avatar"
                             class="rounded-circle border border-3 border-white shadow-lg profile-img">
                    </div>

                    {{-- Info nama dan email --}}
                    <h4 class="fw-bold text-primary">{{ $user->name }}</h4>
                    <p class="text-muted mb-1"><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                    <p class="text-muted small">
                        <i class="bi bi-calendar3"></i> Terdaftar sejak {{ $user->created_at->format('d M Y') }}
                    </p>

                    <hr class="my-4">

                    {{-- Tombol aksi --}}
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('users.edit', $user->id) }}"
                           class="btn btn-lg btn-primary px-4 shadow-sm btn-hover">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profil
                        </a>

                        <a href="{{ route('users.editPassword', $user->id) }}"
                           class="btn btn-lg btn-warning text-dark px-4 shadow-sm btn-hover">
                            <i class="bi bi-key me-1"></i> Ubah Password
                        </a>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="card-footer bg-white text-center text-muted small py-3">
                    <i class="bi bi-shield-lock"></i>
                    Sistem Manajemen Pengguna &middot;
                    <span class="text-primary fw-bold">{{ date('Y') }}</span>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection