<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Barang;
use App\Models\Transaction;

class PegawaiPenjualanController extends Controller
{
    public function index()
    {
        $user = Session::get('user');

        if (!$user || $user->role !== 'pegawai') {
            abort(403, 'Akses ditolak.');
        }

        $barangs = Barang::orderBy('nama_barang', 'asc')->get();
        return view('pegawai.barang', compact('barangs'));
    }

    public function store(Request $request)
    {
        $user = Session::get('user');

        if (!$user || $user->role !== 'pegawai') {
            abort(403, 'Akses ditolak.');
        }

        $items = $request->input('items', []);

        if (empty($items)) {
            return back()->with('error', 'Silakan pilih minimal satu barang untuk dijual.');
        }

        foreach ($items as $item) {
            $barang_id = $item['barang_id'];
            $jumlah = $item['jumlah'];

            $barang = Barang::find($barang_id);

            if (!$barang) continue;

            if ($barang->stok < $jumlah) {
                return back()->with('error', "Stok {$barang->nama_barang} tidak mencukupi!");
            }

            // Kurangi stok
            $barang->stok -= $jumlah;
            $barang->save();

            // Catat transaksi
            Transaction::create([
                'user_id' => $user->id,
                'jenis' => 'pemasukan',
                'jumlah' => $barang->harga * $jumlah,
                'tanggal' => now(),
                'keterangan' => "Penjualan {$barang->nama_barang} ({$jumlah} buah)"
            ]);
        }

        return back()->with('success', 'Penjualan berhasil disimpan, stok otomatis berkurang!');
    }
}
