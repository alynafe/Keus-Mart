@extends('layouts.app')

@section('content')
@php($title = 'Dashboard Keuangan')

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Statistik ringkas -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-center border-success mb-3">
            <div class="card-body">
                <h5 class="card-title text-success">Total Pemasukan</h5>
                <h3>Rp {{ number_format($totalMasuk, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-center border-danger mb-3">
            <div class="card-body">
                <h5 class="card-title text-danger">Total Pengeluaran</h5>
                <h3>Rp {{ number_format($totalKeluar, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Chart Pemasukan & Pengeluaran -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span>📊 Grafik Keuangan Bulanan</span>
        <div>
            <select id="filterBulan" class="form-select form-select-sm d-inline w-auto">
                @for($i=1; $i<=12; $i++)
                    <option value="{{ $i }}" {{ now()->month == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select id="filterTahun" class="form-select form-select-sm d-inline w-auto">
                @for($y=date('Y')-2; $y<=date('Y'); $y++)
                    <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button class="btn btn-light btn-sm text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                ➕ Tambah Transaksi
            </button>
        </div>
    </div>
    <div class="card-body">
        <canvas id="chartKeuangan" height="100"></canvas>
    </div>
</div>


<!-- Riwayat Transaksi -->
<h5 class="mt-4 mb-3 fw-bold">📜 Riwayat Transaksi</h5>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $t)
        <tr>
            <td>
                @if ($t->tanggal)
                {{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}
                @else
                {{ $t->created_at->format('d-m-Y') }}
                @endif
            </td>

            <td>{{ ucfirst($t->jenis) }}</td>
            <td>Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
            <td>{{ $t->keterangan }}</td>
            <td>
                @if ($isAdmin || $t->user_id === $user->id)
                <a href="/transaksi/{{ $t->id }}/edit" class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEdit"
                    data-id="{{ $t->id }}"
                    data-tanggal="{{ $t->tanggal }}"
                    data-jenis="{{ $t->jenis }}"
                    data-jumlah="{{ $t->jumlah }}"
                    data-keterangan="{{ $t->keterangan }}">
                Edit</a>
                <a href="/transaksi/{{ $t->id }}/delete" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
    {{ $transactions->links('pagination::bootstrap-5') }}
</div>


<!-- Modal Tambah Transaksi -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="/transaksi">
      @csrf
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Transaksi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Tanggal Transaksi</label>
          <input type="date" name="tanggal" class="form-control" required value="{{ date('Y-m-d') }}">
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis</label>
          <select name="jenis" class="form-select" required>
            <option value="pemasukan">Pemasukan</option>
            <option value="pengeluaran">Pengeluaran</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <input type="text" name="keterangan" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Transaksi -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEdit" class="modal-content" method="POST">
      @csrf
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="modalEditLabel">Edit Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editId">
        <div class="mb-3">
          <label class="form-label">Tanggal Transaksi</label>
          <input type="date" name="tanggal" id="editTanggal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis</label>
          <select name="jenis" id="editJenis" class="form-select" required>
            <option value="pemasukan">Pemasukan</option>
            <option value="pengeluaran">Pengeluaran</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" id="editJumlah" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <input type="text" name="keterangan" id="editKeterangan" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>



<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartKeuangan').getContext('2d');
let chart;

async function loadChartData(bulan, tahun) {
    const response = await fetch(`/dashboard/chart-data?bulan=${bulan}&tahun=${tahun}`);
    const data = await response.json();

    const hari = [...new Set(data.map(d => d.hari))];
    const pemasukan = hari.map(h => {
        const item = data.find(x => x.hari === h && x.jenis === 'pemasukan');
        return item ? item.total : 0;
    });
    const pengeluaran = hari.map(h => {
        const item = data.find(x => x.hari === h && x.jenis === 'pengeluaran');
        return item ? item.total : 0;
    });

    if (chart) chart.destroy();

    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: hari.map(h => 'Tgl ' + h),
            datasets: [
                { label: 'Pemasukan', data: pemasukan, borderColor: 'green', tension: 0.3, fill: false },
                { label: 'Pengeluaran', data: pengeluaran, borderColor: 'red', tension: 0.3, fill: false }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });

// Saat tombol edit diklik
const modalEdit = document.getElementById('modalEdit');
modalEdit.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    // Ambil data dari atribut
    const id = button.getAttribute('data-id');
    const tanggal = button.getAttribute('data-tanggal');
    const jenis = button.getAttribute('data-jenis');
    const jumlah = button.getAttribute('data-jumlah');
    const keterangan = button.getAttribute('data-keterangan');

    // Isi form di modal
    modalEdit.querySelector('#editId').value = id;
    modalEdit.querySelector('#editTanggal').value = tanggal;
    modalEdit.querySelector('#editJenis').value = jenis;
    modalEdit.querySelector('#editJumlah').value = jumlah;
    modalEdit.querySelector('#editKeterangan').value = keterangan;

    // Ubah action form
    modalEdit.querySelector('#formEdit').action = `/transaksi/${id}/update`;
});

}

// Event listener untuk filter
document.getElementById('filterBulan').addEventListener('change', updateChart);
document.getElementById('filterTahun').addEventListener('change', updateChart);

function updateChart() {
    const bulan = document.getElementById('filterBulan').value;
    const tahun = document.getElementById('filterTahun').value;
    loadChartData(bulan, tahun);
}

// Load chart pertama kali
updateChart();
</script>

@endsection
