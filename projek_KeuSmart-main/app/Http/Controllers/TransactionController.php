<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    // Halaman Dashboard
    public function dashboard()
    {
        if (!Session::has('user')) return redirect('/login');

    $user = Session::get('user');
    $isAdmin = $user->role === 'admin';

    $transactions = $isAdmin
    ? Transaction::orderBy('tanggal', 'desc')->paginate(10)
    : Transaction::where('user_id', $user->id)->orderBy('tanggal', 'desc')->paginate(10);


    $totalMasuk = $transactions->where('jenis', 'pemasukan')->sum('jumlah');
    $totalKeluar = $transactions->where('jenis', 'pengeluaran')->sum('jumlah');

    // --- Tambah data chart per bulan ---
    $chartData = Transaction::selectRaw('MONTH(created_at) as bulan, jenis, SUM(jumlah) as total')
        ->when(!$isAdmin, fn($q) => $q->where('user_id', $user->id))
        ->groupBy('bulan', 'jenis')
        ->orderBy('bulan')
        ->get();
        
        return view('dashboard', compact('user', 'isAdmin', 'transactions', 'totalMasuk', 'totalKeluar', 'chartData'));
    }


    // Simpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
        'jenis' => 'required',
        'jumlah' => 'required|numeric',
        'keterangan' => 'nullable|string',
        'tanggal' => 'required|date',
    ]);
        $user = Session::get('user');
        
        Transaction::create([
        'user_id' => $user->id,
        'jenis' => $request->jenis,
        'jumlah' => $request->jumlah,
        'keterangan' => $request->keterangan,
        'tanggal' => $request->tanggal,
    ]);

    if ($request->jenis === 'pemasukan' && $request->has('barang_id')) {
        \App\Http\Controllers\BarangController::kurangiStok($request->barang_id, $request->jumlah);
    }
        return back()->with('success', 'Transaksi berhasil ditambahkan!');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        if (!Session::has('user')) return redirect('/login');

        $user = Session::get('user');
        $isAdmin = $user->role === 'admin';

        $transaction = Transaction::findOrFail($id);

        // Pegawai hanya boleh edit transaksinya sendiri
        if (!$isAdmin && $transaction->user_id !== $user->id) {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }

        return view('edit', compact('transaction'));
    }

    // Proses update
    public function update(Request $request, $id)
    {
    $request->validate([
        'tanggal' => 'required|date',
        'jenis' => 'required',
        'jumlah' => 'required|numeric',
        'keterangan' => 'nullable|string',
    ]);

    $transaksi = Transaction::findOrFail($id);
    $transaksi->update([
        'tanggal' => $request->tanggal,
        'jenis' => $request->jenis,
        'jumlah' => $request->jumlah,
        'keterangan' => $request->keterangan,
    ]);

    return back()->with('success', 'Transaksi berhasil diperbarui!');
}



    // Hapus transaksi
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $user = Session::get('user');
        $isAdmin = $user->role === 'admin';

        if (!$isAdmin && $transaction->user_id !== $user->id) {
            return redirect('/dashboard')->with('error', 'Tidak bisa menghapus transaksi orang lain!');
        }

        $transaction->delete();

        return redirect('/dashboard')->with('success', 'Transaksi berhasil dihapus!');
    }

    public function laporan(Request $request)
{
    if (!Session::has('user')) return redirect('/login');
    $user = Session::get('user');
    $isAdmin = $user->role === 'admin';

    $jenis = $request->get('jenis'); // pemasukan/pengeluaran
    $dari = $request->get('dari');
    $sampai = $request->get('sampai');

    $query = Transaction::query()
        ->when(!$isAdmin, fn($q) => $q->where('user_id', $user->id))
        ->when($jenis, fn($q) => $q->where('jenis', $jenis))
        ->when($dari && $sampai, fn($q) => $q->whereBetween('tanggal', [$dari, $sampai]))
        ->orderBy('tanggal', 'asc');

    $transactions = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();



    $totalMasuk = $query->clone()->where('jenis', 'pemasukan')->sum('jumlah');
    $totalKeluar = $query->clone()->where('jenis', 'pengeluaran')->sum('jumlah');

    return view('laporan', compact('transactions', 'isAdmin', 'user', 'jenis', 'dari', 'sampai', 'totalMasuk', 'totalKeluar'));
}

    public function laporanPDF(Request $request)
{
    if (!Session::has('user')) return redirect('/login');
    $user = Session::get('user');
    $isAdmin = $user->role === 'admin';

    $jenis = $request->get('jenis');
    $dari = $request->get('dari');
    $sampai = $request->get('sampai');

    $query = Transaction::query()
        ->when(!$isAdmin, fn($q) => $q->where('user_id', $user->id))
        ->when($jenis, fn($q) => $q->where('jenis', $jenis))
        ->when($dari && $sampai, fn($q) => $q->whereBetween('tanggal', [$dari, $sampai]))
        ->orderBy('tanggal', 'asc');

    $transactions = Transaction::orderBy('tanggal', 'asc')->get();

        $total_pemasukan = $transactions->where('jenis', 'pemasukan')->sum('jumlah');
        $total_pengeluaran = $transactions->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo_akhir = $total_pemasukan - $total_pengeluaran;

        $pdf = PDF::loadView('laporan_pdf', compact('transactions', 'total_pemasukan', 'total_pengeluaran', 'saldo_akhir'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream("Laporan_Keuangan_KeuSmart.pdf");
}

    public function chartData(Request $request)
    {
        if (!Session::has('user')) return response()->json([]);

    $user = Session::get('user');
    $isAdmin = $user->role === 'admin';

    $bulan = $request->get('bulan');
    $tahun = $request->get('tahun');

    $query = Transaction::selectRaw('DAY(tanggal) as hari, jenis, SUM(jumlah) as total')
    ->when(!$isAdmin, fn($q) => $q->where('user_id', $user->id))
    ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
    ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
    ->groupBy('hari', 'jenis')
    ->orderBy('hari')
    ->get();

        
        return response()->json($query);
    }

    public function loginProcess(Request $request)
    {
        $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $user = \App\Models\User::where('username', $request->username)->first();
    
    if (!$user || !\Hash::check($request->password, $user->password)) {
        return back()->with('error', 'Username atau password salah.');
    }

    session(['user' => $user]);

    if ($user->role === 'admin') {
        return redirect('/dashboard');
    }
    
    if ($user->role === 'pegawai') {
        return redirect('/pegawai/dashboard');
    }
    return back()->with('error', 'Role tidak dikenali.');
}

}




