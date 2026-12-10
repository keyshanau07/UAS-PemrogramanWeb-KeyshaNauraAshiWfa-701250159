<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    private function getData()
    {
        return session('transaksi', [
            ['id'=>1,'tanggal'=>'2026-12-01','jenis'=>'pemasukan','kategori'=>'Gaji','jumlah'=>3000000,'keterangan'=>'Gaji Desember'],
            ['id'=>2,'tanggal'=>'2026-12-02','jenis'=>'pengeluaran','kategori'=>'Makanan','jumlah'=>50000,'keterangan'=>'Makan siang'],
            ['id'=>3,'tanggal'=>'2026-12-03','jenis'=>'pengeluaran','kategori'=>'Transport','jumlah'=>25000,'keterangan'=>'Ongkos ojek'],
        ]);
    }

    public function index()
    {
        $transaksi = $this->getData();
        $totalMasuk = collect($transaksi)->where('jenis','pemasukan')->sum('jumlah');
        $totalKeluar = collect($transaksi)->where('jenis','pengeluaran')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;
        return view('transaksi.index', compact('transaksi','totalMasuk','totalKeluar','saldo'));
    }

    public function store(Request $request)
{
    // Validasi 1: input wajib diisi
    $request->validate([
        'tanggal' => 'required|date',
        'jenis' => 'required|in:pemasukan,pengeluaran',
        'kategori' => 'required|string|max:50',
        'jumlah' => 'required|numeric|min:1',
    ]);

    // Logika 1: if-then - jumlah harus positif
    if ((int)$request->jumlah <= 0) {
        return back()->with('success','Jumlah harus lebih dari 0!');
    }

    // Logika 2: switch-case - tentukan label jenis
    switch ($request->jenis) {
        case 'pemasukan':
            $label = 'Pemasukan';
            break;
        case 'pengeluaran':
            $label = 'Pengeluaran';
            break;
        default:
            $label = 'Lainnya';
            break;
    }

    $data = $this->getData();
    $data[] = [
        'id' => count($data)+1,
        'tanggal' => $request->tanggal,
        'jenis' => $request->jenis,
        'kategori' => $request->kategori,
        'jumlah' => (int)$request->jumlah,
        'keterangan' => $request->keterangan . ' - ' . $label,
    ];
    session(['transaksi'=>$data]);
    return redirect('/transaksi')->with('success','Transaksi berhasil ditambah!');
}

    public function destroy($id)
    {
        $data = collect($this->getData())->reject(fn($t)=>$t['id']==$id)->values()->all();
        session(['transaksi'=>$data]);
        return redirect('/transaksi')->with('success','Transaksi berhasil dihapus!');
    }
}