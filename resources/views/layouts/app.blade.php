<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Sistem Perpustakaan</h1>

    <a href="/siswa" class="btn btn-primary">Siswa</a>
    <a href="/buku" class="btn btn-success">Buku</a>
    <a href="/" class="btn btn-danger">Dashboard</a>
    <a href="/peminjaman" class="btn btn-warning">Peminjaman</a>

    <hr>

    @yield('content')

</div>

</body>
</html>