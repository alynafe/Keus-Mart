<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Debt;
use Illuminate\Support\Facades\Session;

class PegawaiController extends Controller
{
    // Halaman dashboard pegawai
    public function index()
{
    if (!session()->has('user')) return redirect('/login');

    $user = session('user');
    if ($user->role !== 'pegawai') return redirect('/dashboard');

    // Ambil transaksi pegawai
    $transactions = \App\Models\Transaction::where('user_id', $user->id)
        ->orderBy('tanggal', 'desc')
        ->paginate(10);

    // Ambil hutang/piutang pegawai
    $debts = \App\Models\Debt::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // Tambahkan total pemasukan & pengeluaran
    $total_pemasukan = \App\Models\Transaction::where('user_id', $user->id)
        ->where('jenis', 'pemasukan')
        ->sum('jumlah');

    $total_pengeluaran = \App\Models\Transaction::where('user_id', $user->id)
        ->where('jenis', 'pengeluaran')
        ->sum('jumlah');

    return view('pegawai.dashboard', compact('user', 'transactions', 'debts', 'total_pemasukan', 'total_pengeluaran'));
}

    // Input pemasukan/pengeluaran
    public function storeTransaksi(Request $request)
    {
        $request->validate([
            'jenis' => 'required',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $user = Session::get('user');

        Transaction::create([
            'user_id' => $user->id,
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Transaksi berhasil ditambahkan!');
    }

    // Input hutang/piutang
    public function storeHutangPiutang(Request $request)
    {
        $request->validate([
            'jenis' => 'required',
            'nama_orang' => 'required',
            'jumlah' => 'required|numeric',
            'jatuh_tempo' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $user = Session::get('user');

        Debt::create([
            'user_id' => $user->id,
            'jenis' => $request->jenis,
            'nama_orang' => $request->nama_orang,
            'jumlah' => $request->jumlah,
            'jatuh_tempo' => $request->jatuh_tempo,
            'keterangan' => $request->keterangan,
            'status_lunas' => false,
        ]);

        return back()->with('success', 'Data hutang/piutang berhasil ditambahkan!');
    }
}
