<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class PembukuanQbController extends Controller
{
    public function index()
    {
        $pembukuan = DB::table('pembukuan')->get();
        return view('pembukuan_qb.index', compact('pembukuan'));
    }

    public function create()
    {
        return view('pembukuan_qb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis_transaksi' => 'required|in:Pemasukan,Pengeluaran',
            'kategori' => 'required|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        DB::table('pembukuan')->insert([
            'tanggal' => $request->tanggal,
            'jenis_transaksi' => $request->jenis_transaksi,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pembukuan-qb.index')->with('success', 'Data pembukuan berhasil ditambahkan! (QB)');
    }

    public function edit($id)
    {
        $pembukuan = DB::table('pembukuan')->where('id', $id)->first();
        return view('pembukuan_qb.edit', compact('pembukuan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis_transaksi' => 'required|in:Pemasukan,Pengeluaran',
            'kategori' => 'required|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        DB::table('pembukuan')->where('id', $id)->update([
            'tanggal' => $request->tanggal,
            'jenis_transaksi' => $request->jenis_transaksi,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'updated_at' => now(),
        ]);

        return redirect()->route('pembukuan-qb.index')->with('success', 'Data pembukuan berhasil diperbarui! (QB)');
    }

    public function destroy($id)
    {
        DB::table('pembukuan')->where('id', $id)->delete();
        return redirect()->route('pembukuan-qb.index')->with('success', 'Data pembukuan berhasil dihapus! (QB)');
    }
}
