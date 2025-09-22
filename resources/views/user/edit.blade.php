@extends('layout')

@section('title', 'Edit Pengguna')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Pengguna</h2>

    <form method="POST" action="{{ route('user.update', $user->id) }}">
        @csrf
        @method('PUT')

        {{-- ID Pengguna (readonly) --}}
        <div class="mb-3">
            <label class="form-label">ID Pengguna</label>
            <input type="text" class="form-control" value="{{ $user->id }}" readonly>
        </div>

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $user->name) }}" required>
            @error('name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="text-danger mt-1">{{ $message }}</div> 
            @enderror
        </div>

        {{-- Password (opsional) --}}
        <div class="mb-3"> 
            <label for="password" class="form-label">Password (biarkan kosong jika tidak diubah)</label>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Isi jika ingin ubah password">
            @error('password')
                <div class="text-danger mt-1">{{ $message }}</div>  
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" placeholder="Ulangi password jika diubah">
            @error('password_confirmation')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
