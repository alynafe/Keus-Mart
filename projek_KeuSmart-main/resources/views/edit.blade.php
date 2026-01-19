@extends('layouts.app')

@section('content')
@php($title = 'Edit Transaksi')

<form action="/transaksi/{{ $transaction->id }}/update" method="POST" class="max-w-lg mx-auto">
    @csrf
    <div class="mb-3">
        <label>Jenis</label>
        <select name="jenis" class="w-full border rounded p-2">
            <option value="pemasukan" {{ $transaction->jenis == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
            <option value="pengeluaran" {{ $transaction->jenis == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" value="{{ $transaction->jumlah }}" class="w-full border rounded p-2">
    </div>
    <div class="mb-3">
        <label>Keterangan</label>
        <input type="text" name="keterangan" value="{{ $transaction->keterangan }}" class="w-full border rounded p-2">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    <a href="/dashboard" class="bg-gray-400 text-white px-4 py-2 rounded ml-2">Batal</a>
</form>
@endsection
