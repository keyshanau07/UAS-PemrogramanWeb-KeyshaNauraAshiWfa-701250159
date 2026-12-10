<!DOCTYPE html>
<html>
<head>
<title>Manajemen Keuangan Pribadi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
<div class="container">
<a class="navbar-brand" href="/transaksi">KeuanganKu</a>
<div>
<a class="btn btn-light btn-sm me-2" href="/transaksi">Transaksi</a>
<a class="btn btn-light btn-sm me-2" href="/anggaran">Anggaran</a>
<a class="btn btn-light btn-sm" href="/laporan">Laporan</a>
</div>
</div>
</nav>
<div class="container">
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@yield('content')
</div>
</body>
</html>