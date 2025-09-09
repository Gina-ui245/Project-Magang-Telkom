@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Pengguna</h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
    <a href="{{ route('user.create') }}" class="btn btn-primary">
        Tambah Pengguna
    </a>
    <a href="{{ route('images.upload') }}" class="btn btn-success ms-2">
        Upload Gambar
    </a>
</div>

    {{-- Tabel daftar user --}}
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>  
        <tbody>
            @forelse ($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                   <td>
                    <div class="d-flex justify-content-between align-items-center">
                            <span id="password-{{ $user->id }}">••••••</span>
                            <button type="button" 
                                    class="btn btn-sm btn-secondary ms-2"
                                    onclick="togglePassword({{ $user->id }}, '{{ $user->password }}')">
                                Lihat
                            </button>
                        </div>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('user.show', $user->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada pengguna</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</script>
@endsection
