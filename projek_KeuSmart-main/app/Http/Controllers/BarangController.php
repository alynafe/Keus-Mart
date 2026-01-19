<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Illuminate\Support\Facades\Session;

class BarangController extends Controller
{
    // 🔹 Tampilkan daftar barang
    public function index()
    {
        $user = Session::get('user');
        $role = $user->role ?? 'guest';

        $barangs = Barang::orderBy('nama_barang', 'asc')->paginate(10);

        return view('barang.index', compact('barangs', 'role'));
    }

    // 🔹 Tambah barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer|min:0',
            'keterangan' => 'nullable|string'
        ]);

        Barang::create($request->all());
        return back()->with('success', 'Barang berhasil ditambahkan!');
    }

    // 🔹 Update stok atau data barang
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Data barang berhasil diperbarui!');
    }

    // 🔹 Hapus barang (hanya untuk admin)
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return back()->with('success', 'Barang berhasil dihapus!');
    }

    // 🔹 Kurangi stok otomatis saat penjualan
    public static function kurangiStok($barang_id, $jumlah)
    {
        $barang = Barang::find($barang_id);
        if ($barang) {
            $barang->stok -= $jumlah;
            if ($barang->stok < 0) $barang->stok = 0;
            $barang->save();
        }
    }
}
