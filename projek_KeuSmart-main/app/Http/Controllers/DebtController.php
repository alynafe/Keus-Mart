<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Debt;
use Illuminate\Support\Facades\Session;

class DebtController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) return redirect('/login');

        $user = Session::get('user');
        $isAdmin = $user->role === 'admin';

        $debts = $isAdmin
            ? Debt::with('user')->latest()->get()
            : Debt::where('user_id', $user->id)->latest()->get();

        $totalHutang = $debts->where('jenis', 'hutang')->sum('jumlah');
        $totalPiutang = $debts->where('jenis', 'piutang')->sum('jumlah');

        return view('debts.index', compact('debts', 'totalHutang', 'totalPiutang', 'user', 'isAdmin'));
    }

    public function store(Request $request)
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

        return back()->with('success', 'Data berhasil ditambahkan!');
    }

    public function markLunas($id)
    {
        $debt = Debt::findOrFail($id);
        $debt->update(['status_lunas' => true]);
        return back()->with('success', 'Status hutang/piutang telah dilunasi.');
    }

    public function destroy($id)
    {
        Debt::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}
