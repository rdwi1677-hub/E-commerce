@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Pengguna</h2>
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Tambah Pengguna Baru</a>

    {{-- Pesan sukses --}}
    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                {{-- Kolom foto profil --}}
                <th>Foto</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th width="250px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>
                    @if ($user->photo)
                        <img src="{{ asset($user->photo) }}" 
                             alt="{{ $user->name }}" 
                             style="max-width: 70px; height: auto; border-radius:50%;">
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role ?? 'User' }}</td>
                <td>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        <a class="btn btn-info btn-sm" href="{{ route('users.show', $user->id) }}">Lihat</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('users.edit', $user->id) }}">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {!! $users->links() !!}
</div>
@endsection
