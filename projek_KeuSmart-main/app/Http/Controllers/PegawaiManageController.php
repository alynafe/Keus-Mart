<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class PegawaiManageController extends Controller
{
    // Daftar semua pegawai
    public function index()
    {
        $user = Session::get('user');
        if (!$user || $user->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }

        $pegawais = User::where('role', 'pegawai')->orderBy('id', 'asc')->paginate(10);
        return view('/pegawai', compact('pegawais'));
    }

    // Tambah pegawai baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:4',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'pegawai',
        ]);

        return back()->with('success', 'Pegawai baru berhasil ditambahkan!');
    }

    // Update data pegawai
    public function update(Request $request, $id)
    {
        $pegawai = User::find($id);
        if (!$pegawai) {
            return back()->with('error', 'Pegawai tidak ditemukan!');
        }

        $request->validate([
            'username' => 'required|unique:users,username,' . $id,
            'password' => 'nullable|min:4'
        ]);

        $pegawai->username = $request->username;

        if ($request->filled('password')) {
            $pegawai->password = Hash::make($request->password);
        }

        $pegawai->save();

        return back()->with('success', 'Data pegawai berhasil diperbarui!');
    }



    // Hapus pegawai
    public function destroy($id)
    {
        $pegawai = User::findOrFail($id);
        $pegawai->delete();

        return back()->with('success', 'Pegawai berhasil dihapus!');
    }
}
