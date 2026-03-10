<?php
namespace App\Http\Controllers;

use App\Models\Pembukuan;
use Illuminate\Http\Request;

class PembukuanController extends Controller
{
public function index()
{
$pembukuan = Pembukuan::all();
return view('pembukuan.index', compact('pembukuan'));
}

public function create()
{
return view('pembukuan.create');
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

Pembukuan::create($request->all());

return redirect()->route('pembukuan.index')->with('success', 'Data pembukuan berhasil ditambahkan!');
}

public function edit(Pembukuan $pembukuan)
{
return view('pembukuan.edit', compact('pembukuan'));
}

public function update(Request $request, Pembukuan $pembukuan)
{
$request->validate([
'tanggal' => 'required|date',
'jenis_transaksi' => 'required|in:Pemasukan,Pengeluaran',
'kategori' => 'required|max:255',
'jumlah' => 'required|numeric|min:0',
'keterangan' => 'nullable',
]);

$pembukuan->update($request->all());

return redirect()->route('pembukuan.index')->with('success', 'Data pembukuan berhasil diperbarui!');
}

public function destroy(Pembukuan $pembukuan)
{
$pembukuan->delete();

return redirect()->route('pembukuan.index')->with('success', 'Data pembukuan berhasil dihapus!');
}
}