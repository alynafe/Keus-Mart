@extends('layouts.app')

@section('content')
@php($title = 'Laporan Keuangan')

<div class="card mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span>Cari Laporan</span>
    </div>
    <div class="card-body">
        <form method="GET" action="/laporan" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Jenis Transaksi</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua</option>
                    <option value="pemasukan" {{ request('jenis')=='pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="pengeluaran" {{ request('jenis')=='pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-fill">Tampilkan</button>
                <a href="{{ url('/laporan/pdf?'.http_build_query(request()->all())) }}" class="btn btn-success flex-fill">📄 Cetak PDF</a>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan -->



<h5>Hasil Laporan Transaksi</h5>
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            @if($isAdmin)<th>Penginput</th>@endif
        </tr>
    </thead>
    <tbody>
        @forelse ($transactions as $t)
        <tr>
            <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}</td>
            <td>{{ ucfirst($t->jenis) }}</td>
            <td>Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
            <td>{{ $t->keterangan }}</td>
            @if($isAdmin)<td>{{ $t->user->username }}</td>@endif
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">Tidak ada data ditemukan</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
    {{ $transactions->links('pagination::bootstrap-5') }}
</div>


@endsection
