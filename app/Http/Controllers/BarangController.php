<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::latest()->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = ['Elektronik', 'Alat Tulis', 'Perabot', 'Pakaian', 'Lainnya'];
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang'     => 'required|string|unique:tabel_barang,kode_barang',
            'nama_barang'     => 'required|string',
            'kategori_barang' => 'required|string',
            'status'          => 'required|string|in:Aktif,Tidak Aktif',
        ]);

        Barang::create($validated);

        return redirect('/barang')->with('success', 'Data berhasil ditambahkan');
    }
}