<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatQbController extends Controller
{
    public function index()
    {
        $obat = Obat::all();
        return view('obat_qb.index', compact('obat'));
    }

    public function create()
    {
        return view('obat_qb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
          'nama_obat' => 'required|max:255',
          'kategori' => 'required|max:255',
          'satuan' => 'required|max:100',
          'harga' => 'required|numeric|min:0',
          'stok' => 'required|integer|min:0',
          'keterangan' => 'nullable|max:1000',
        ], [
          'nama_obat.required' => 'Nama obat wajib diisi.',
          'kategori.required' => 'Kategori wajib diisi.',
          'satuan.required' => 'Satuan wajib diisi.',
          'harga.required' => 'Harga wajib diisi.',
          'harga.numeric' => 'Harga harus berupa angka.',
          'harga.min' => 'Harga tidak boleh negatif.',
          'stok.required' => 'Stok wajib diisi.',
          'stok.integer' => 'Stok harus berupa bilangan bulat.',
          'stok.min' => 'Stok tidak boleh negatif.',
        ]);

        $obat = Obat::create([
          'nama_obat' => $request->nama_obat,
          'kategori' => $request->kategori,
          'satuan' => $request->satuan,
          'harga' => $request->harga,
          'stok' => $request->stok,
          'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('obat_qb.index')->with('success', 'Data obat berhasil ditambahkan!');
    }

    public function show($id)
    {
        $obat = Obat::findOrFail($id);
        return view('obat_qb.show', compact('obat'));
    }

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('obat_qb.edit', compact('obat'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
          'nama_obat' => 'required|max:255',
          'kategori' => 'required|max:255',
          'satuan' => 'required|max:100',
          'harga' => 'required|numeric|min:0',
          'stok' => 'required|integer|min:0',
          'keterangan' => 'nullable|max:1000',
        ], [
          'nama_obat.required' => 'Nama obat wajib diisi.',
          'kategori.required' => 'Kategori wajib diisi.',
          'satuan.required' => 'Satuan wajib diisi.',
          'harga.required' => 'Harga wajib diisi.',
          'harga.numeric' => 'Harga harus berupa angka.',
          'harga.min' => 'Harga tidak boleh negatif.',
          'stok.required' => 'Stok wajib diisi.',
          'stok.integer' => 'Stok harus berupa bilangan bulat.',
          'stok.min' => 'Stok tidak boleh negatif.',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
          'nama_obat' => $request->nama_obat,
          'kategori' => $request->kategori,
          'satuan' => $request->satuan,
          'harga' => $request->harga,
          'stok' => $request->stok,
          'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('obat_qb.index')->with('success', 'Data obat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();
        return redirect()->route('obat_qb.index')->with('success', 'Data obat berhasil dihapus!');
    }
}