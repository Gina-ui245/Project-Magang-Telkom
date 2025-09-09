@extends('layout')

@section('title', 'Daftar Pengguna (Debug Password Hash)')

@section('content')
<div class="container mt-4">
    <h1 class="h4 mb-4 text-gray-800">Daftar Pengguna</h1>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Password (Hash)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><code>{{ $user->password }}</code></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada pengguna yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
