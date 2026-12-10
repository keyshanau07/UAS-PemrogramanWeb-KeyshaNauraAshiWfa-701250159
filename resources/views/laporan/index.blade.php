@extends('layout')

@section('content')
<h3>Laporan Keuangan</h3>

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card bg-success text-white p-3">
            Total Pemasukan<br><b>Rp {{ number_format($pemasukan) }}</b>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white p-3">
            Total Pengeluaran<br><b>Rp {{ number_format($pengeluaran) }}</b>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white p-3">
            Saldo<br><b>Rp {{ number_format($saldo) }}</b><br>
            {{ $status }} - Level: {{ $level }}
        </div>
    </div>
</div>

<h5>Daftar Transaksi</h5>
<table class="table table-bordered">
    <tr><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Jumlah</th></tr>
    @foreach($transaksi as $t)
    <tr>
        <td>{{ $t['tanggal'] }}</td>
        <td>{{ $t['jenis'] }}</td>
        <td>{{ $t['kategori'] }}</td>
        <td>Rp {{ number_format($t['jumlah']) }}</td>
    </tr>
    @endforeach
</table>
@endsection