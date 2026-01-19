@extends('layouts.app')

@section('content')
@php($title = 'Hutang & Piutang')

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-center border-danger">
            <div class="card-body">
                <h5 class="text-danger">Total Hutang</h5>
                <h3>Rp {{ number_format($totalHutang,0,',','.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-center border-success">
            <div class="card-body">
                <h5 class="text-success">Total Piutang</h5>
                <h3>Rp {{ number_format($totalPiutang,0,',','.') }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">Tambah Hutang / Piutang</div>
    <div class="card-body">
        <form method="POST" action="/hutang-piutang">
            @csrf
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jenis</label>
                    <select name="jenis" class="form-select">
                        <option value="hutang">Hutang</option>
                        <option value="piutang">Piutang</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama_orang" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo" class="form-control">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control">
            </div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<h5>Daftar Hutang & Piutang</h5>
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Jatuh Tempo</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($debts as $d)
        <tr>
            <td>{{ $d->created_at->format('d-m-Y') }}</td>
            <td>{{ ucfirst($d->jenis) }}</td>
            <td>{{ $d->nama_orang }}</td>
            <td>Rp {{ number_format($d->jumlah,0,',','.') }}</td>
            <td>{{ $d->jatuh_tempo ?? '-' }}</td>
            <td>{!! $d->status_lunas ? '<span class="badge bg-success">Lunas</span>' : '<span class="badge bg-warning text-dark">Belum Lunas</span>' !!}</td>
            <td>
                @if (!$d->status_lunas)
                <a href="/hutang-piutang/{{ $d->id }}/lunas" class="btn btn-sm btn-outline-success">Tandai Lunas</a>
                @endif
                <a href="/hutang-piutang/{{ $d->id }}/delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
