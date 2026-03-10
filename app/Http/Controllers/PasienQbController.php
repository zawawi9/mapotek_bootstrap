<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class PasienQbController extends Controller
{
    public function index()
    {
        $pasien = DB::table('pasien')->get();
        return view('pasien_qb.index', compact('pasien'));
    }

    public function create()
    {
        return view('pasien_qb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|max:255',
            'alamat' => 'required',
            'no_telp' => 'required|max:20',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
        ]);

        DB::table('pasien')->insert([
            'nama_pasien' => $request->nama_pasien,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pasien-qb.index')->with('success', 'Data pasien berhasil ditambahkan! (QB)');
    }

    public function edit($id)
    {
        $pasien = DB::table('pasien')->where('id', $id)->first();
        return view('pasien_qb.edit', compact('pasien'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pasien' => 'required|max:255',
            'alamat' => 'required',
            'no_telp' => 'required|max:20',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
        ]);

        DB::table('pasien')->where('id', $id)->update([
            'nama_pasien' => $request->nama_pasien,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'updated_at' => now(),
        ]);

        return redirect()->route('pasien-qb.index')->with('success', 'Data pasien berhasil diperbarui! (QB)');
    }

    public function destroy($id)
    {
        DB::table('pasien')->where('id', $id)->delete();
        return redirect()->route('pasien-qb.index')->with('success', 'Data pasien berhasil dihapus! (QB)');
    }
}
