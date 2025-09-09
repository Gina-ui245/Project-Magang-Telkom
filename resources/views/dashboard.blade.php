<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Dashboard</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-light">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <h3>Selamat datang, {{ Auth::user()->name ?? 'User' }}</h3>
    <p>Email: {{ Auth::user()->email ?? '' }}</p>

    <a href="{{ route('download.excel') }}" class="btn btn-success mt-3">Download Users Excel</a>
</div>

</body>
</html>
