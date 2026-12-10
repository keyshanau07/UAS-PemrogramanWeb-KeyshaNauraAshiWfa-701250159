@extends('layout')
@section('content')
<h3>Anggaran</h3>
<form action="/anggaran" method="POST" class="card p-3 mb-3">
@csrf
<div class="row">
<div class="col"><input type="text" name="kategori" placeholder="Kategori" class="form-control" required></div>
<div class="col"><input type="number" name="batas" placeholder="Batas Anggaran" class="form-control" required></div>
<div class="col"><button class="btn btn-primary">Tambah Anggaran</button></div>
</div>
</form>

<table class="table table-bordered">
<tr><th>Kategori</th><th>Batas</th><th>Terpakai</th><th>Sisa</th><th>Status</th><th>Aksi</th></tr>
@foreach($anggaran as $a)
<tr>
<td>{{ $a['kategori'] }}</td>
<td>Rp {{ number_format($a['batas']) }}</td>
<td>Rp {{ number_format($a['terpakai']) }}</td>
<td>Rp {{ number_format($a['batas'] - $a['terpakai']) }}</td>
<td>
@if($a['terpakai'] > $a['batas']) <span class="badge bg-danger">Melebihi!</span>
@elseif($a['terpakai'] >= $a['batas']*0.8) <span class="badge bg-warning">Hampir Habis</span>
@else <span class="badge bg-success">Aman</span> @endif
</td>
<td><form action="/anggaran/{{ $a['id'] }}" method="POST">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
</tr>
@endforeach
</table>
@endsection