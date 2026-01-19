@extends(session('user')->role === 'pegawai' ? 'layouts.app_pegawai' : 'layouts.app')

@section('content')
@php($title = 'Kelola Barang')


@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Form Tambah Barang -->
@if($role === 'admin' || $role === 'pegawai')
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        Tambah / Update Barang
    </div>
    <div class="card-body">
        <form action="/barang/store" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control">
            </div>
            <div class="col-12 text-end">
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Daftar Barang -->
<div class="card">
    <div class="card-header bg-light fw-bold">Daftar Barang</div>
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-primary">
        <tr>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga (Rp)</th>
            <th>Keterangan</th>
            @if($role === 'admin')
            <th width="20%">Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($barangs as $b)
        <tr>
            <td>{{ $b->nama_barang }}</td>
            <td>{{ $b->stok }}</td>
            <td>{{ number_format($b->harga, 0, ',', '.') }}</td>
            <td>{{ $b->keterangan }}</td>

            @if($role === 'admin')
            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editBarang{{ $b->id }}">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
                <form action="/barang/delete/{{ $b->id }}" method="GET" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?')">
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>

@foreach($barangs as $b)
<div class="modal fade" id="editBarang{{ $b->id }}" tabindex="-1" aria-labelledby="editBarangLabel{{ $b->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="/barang/update/{{ $b->id }}">
            @csrf
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editBarangLabel{{ $b->id }}">
                    <i class="bi bi-pencil-square me-1"></i> Edit Barang: {{ $b->nama_barang }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="{{ $b->nama_barang }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ $b->stok }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ $b->harga }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ $b->keterangan }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach


<div class="d-flex justify-content-center mt-3">
    {{ $barangs->links('pagination::bootstrap-5') }}
</div>

        <div class="d-flex justify-content-center">{{ $barangs->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
