@extends('layouts.app')

@section('content')
@php($title = 'Kelola Pegawai')

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span>Daftar Pegawai</span>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">+ Tambah Pegawai</button>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr class="text-center">
            <th>ID</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pegawais as $p)
        <tr class="text-center">
            <td>{{ $p->id }}</td>
            <td>{{ $p->username }}</td>
            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPegawai{{ $p->id }}">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
                <a href="/users/delete/{{ $p->id }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pegawai ini?')">
                    <i class="bi bi-trash"></i> Hapus
                </a>
            </td>
        </tr>

        
        @endforeach
    </tbody>
</table>

<!-- Modal Edit Pegawai -->
        <div class="modal fade" id="editPegawai{{ $p->id }}" tabindex="-1" aria-labelledby="editPegawaiLabel{{ $p->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="/users/update/{{ $p->id }}">
                    @csrf
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">Edit Pegawai: {{ $p->username }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $p->username }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru (opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $pegawais->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Pegawai -->
<div class="modal fade" id="modalTambahPegawai" tabindex="-1" aria-labelledby="modalTambahPegawaiLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="/users/store">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Pegawai Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
