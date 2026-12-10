<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggaran = session('anggaran', [
            ['id'=>1,'kategori'=>'Makanan','batas'=>1000000,'terpakai'=>500000],
            ['id'=>2,'kategori'=>'Transport','batas'=>500000,'terpakai'=>250000],
            ['id'=>3,'kategori'=>'Hiburan','batas'=>300000,'terpakai'=>150000],
        ]);
        return view('anggaran.index', compact('anggaran'));
    }

    public function store(Request $request)
{
    // Validasi 1: kategori wajib diisi
    // Validasi 2: batas harus angka & minimal 1
    // Validasi 3: bulan wajib diisi
    $request->validate([
        'kategori' => 'required|string|max:50',
        'batas' => 'required|numeric|min:1',
        'bulan' => 'required|string|max:20',
    ]);

    // Logika 1: if-then - batas harus positif
    if ((int)$request->batas <= 0) {
        return back()->with('success','Batas anggaran harus lebih dari 0!');
    }

    // Logika 2: switch-case - tentukan icon berdasarkan kategori
    switch ($request->kategori) {
        case 'Makanan':
            $icon = '🍔 Makanan';
            break;
        case 'Transportasi':
            $icon = '🚌 Transportasi';
            break;
        case 'Hiburan':
            $icon = '🎮 Hiburan';
            break;
        default:
            $icon = '📦 ' . $request->kategori;
            break;
    }

    $data = $this->getData();
    $data[] = [
        'id' => count($data)+1,
        'kategori' => $request->kategori,
        'batas' => (int)$request->batas,
        'bulan' => $request->bulan,
        'label' => $icon,
    ];
    session(['anggaran'=>$data]);
    return redirect('/anggaran')->with('success','Anggaran berhasil ditambah!');
}

    public function destroy($id)
    {
        $data = collect(session('anggaran', []))->reject(fn($a)=>$a['id']==$id)->values()->all();
        session(['anggaran'=>$data]);
        return redirect('/anggaran')->with('success','Anggaran berhasil dihapus!');
    }
}