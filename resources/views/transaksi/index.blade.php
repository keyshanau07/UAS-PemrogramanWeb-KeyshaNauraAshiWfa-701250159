@extends('layout')
@section('content')
<h3>Transaksi</h3>
<div class="row mb-3">
<div class="col"><div class="card bg-success text-white p-3">Pemasukan<br><b>Rp {{ number_format($totalMasuk) }}</b></div></div>
<div class="col"><div class="card bg-danger text-white p-3">Pengeluaran<br><b>Rp {{ number_format($totalKeluar) }}</b></div></div>
<div class="col"><div class="card bg-primary text-white p-3">Saldo<br><b>Rp {{ number_format($saldo) }}</b></div></div>
</div>

<form action="/transaksi" method="POST" class="card p-3 mb-3">
@csrf
<div class="row">
<div class="col"><input type="date" name="tanggal" class="form-control" required></div>
<div class="col"><select name="jenis" class="form-control"><option value="pemasukan">Pemasukan</option><option value="pengeluaran">Pengeluaran</option></select></div>
<div class="col"><input type="text" name="kategori" placeholder="Kategori" class="form-control" required></div>
<div class="col"><input type="number" name="jumlah" placeholder="Jumlah" class="form-control" required></div>
<div class="col"><input type="text" name="keterangan" placeholder="Keterangan" class="form-control"></div>
<div class="col"><button class="btn btn-primary">Tambah</button></div>
</div>
</form>

<table class="table table-bordered">
<tr><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Jumlah</th><th>Keterangan</th><th>Aksi</th></tr>
@foreach($transaksi as $t)
<tr>
<td>{{ $t['tanggal'] }}</td>
<td>{{ $t['jenis'] }}</td>
<td>{{ $t['kategori'] }}</td>
<td>Rp {{ number_format($t['jumlah']) }}</td>
<td>{{ $t['keterangan'] }}</td>
<td><form action="/transaksi/{{ $t['id'] }}" method="POST">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
</tr>
@endforeach
</table>
@endsection