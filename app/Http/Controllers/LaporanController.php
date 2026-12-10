<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $transaksi = session('transaksi', []);
        $anggaran = session('anggaran', []);

        $pemasukan = 0;
        $pengeluaran = 0;

        // Perulangan + if-then
        foreach ($transaksi as $t) {
            if ($t['jenis'] == 'pemasukan') {
                $pemasukan += $t['jumlah'];
            } else {
                $pengeluaran += $t['jumlah'];
            }
        }

        $saldo = $pemasukan - $pengeluaran;

        // Logika if-then - status saldo
        if ($saldo < 0) {
            $status = 'Boros! Pengeluaran lebih besar';
        } elseif ($saldo == 0) {
            $status = 'Pas, tidak ada sisa';
        } else {
            $status = 'Hemat, masih ada sisa';
        }

        // Logika switch-case - level hemat
        switch (true) {
            case ($saldo < 0):
                $level = 'Merah';
                break;
            case ($saldo < 100000):
                $level = 'Kuning';
                break;
            default:
                $level = 'Hijau';
                break;
        }

        return view('laporan.index', compact('transaksi', 'anggaran', 'pemasukan', 'pengeluaran', 'saldo', 'status', 'level'));
    }
}