@extends('layout')

@section('title', 'Detail Pengguna')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Detail Pengguna</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            {{-- Password hanya untuk debugging, sebaiknya tidak ditampilkan di produksi --}}
            <p><strong>Password (Hash):</strong> <code>{{ $user->password }}</code></p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning">Edit</a>
        
        <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                Hapus
            </button>
        </form>
    </div>
</div>
@endsection
