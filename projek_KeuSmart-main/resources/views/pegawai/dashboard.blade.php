@extends('layouts.app_pegawai')

@section('content')
@php($title = 'Dashboard Pegawai')

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif


<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-success shadow-sm">
            <div class="card-body text-center">
                <h6 class="text-success fw-bold">Total Pemasukan</h6>
                <h4 class="fw-bold text-success">
                    Rp {{ number_format($total_pemasukan, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card border-danger shadow-sm">
            <div class="card-body text-center">
                <h6 class="text-danger fw-bold">Total Pengeluaran</h6>
                <h4 class="fw-bold text-danger">
                    Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>


<h4 class="mb-3">Input Pemasukan / Pengeluaran Harian</h4>
<form method="POST" action="/pegawai/transaksi" class="row g-3 mb-4">
    @csrf
    <div class="col-md-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required value="{{ date('Y-m-d') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select">
            <option value="pemasukan">Pemasukan</option>
            <option value="pengeluaran">Pengeluaran</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control">
    </div>
    <div class="col-12 text-end">
        <button class="btn btn-primary">Simpan</button>
    </div>
</form>



<hr>

<h5>Riwayat Transaksi Anda</h5>
<table class="table table-striped">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $t)
        <tr>
            <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}</td>
            <td>{{ ucfirst($t->jenis) }}</td>
            <td>Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
            <td>{{ $t->keterangan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $transactions->links('pagination::bootstrap-5') }}

<hr>



@endsection
