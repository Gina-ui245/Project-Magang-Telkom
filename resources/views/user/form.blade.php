@extends('layout')

@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru')

@section('content')
<div class="container mt-4">
    <h2>{{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h2>

    <form method="POST" action="{{ isset($user) ? route('user.update', $user->id) : route('user.store') }}">
        @csrf
        @if(isset($user))
            @method('PUT')
        @endif

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $user->name ?? '') }}" required>
            @error('name') 
                <div class="text-danger">{{ $message }}</div> 
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email ?? '') }}" required>
            @error('email') 
                <div class="text-danger">{{ $message }}</div> 
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
                   @if(!isset($user)) required @endif>
            @error('password') 
                <div class="text-danger">{{ $message }}</div> 
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                   @if(!isset($user)) required @endif>
            @error('password_confirmation') 
                <div class="text-danger">{{ $message }}</div> 
            @enderror
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary">
            {{ isset($user) ? 'Update' : 'Simpan' }}
        </button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
