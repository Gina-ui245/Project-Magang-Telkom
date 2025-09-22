<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Password</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td> {{-- perbaikan dari username -> name --}}
            <td>{{ $user->email }}</td>
            <td>******</td> {{-- jangan tampilkan password asli --}}
        </tr>
        @endforeach
    </tbody>
</table>
