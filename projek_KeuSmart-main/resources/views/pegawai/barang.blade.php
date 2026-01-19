@extends('layouts.app_pegawai')

@section('content')
@php($title = 'Penjualan Barang')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-header bg-info text-white fw-bold">Form Penjualan Barang</div>
    <div class="card-body">
        <form method="POST" action="/pegawai/barang/store" id="penjualanForm">
            @csrf
            <div id="itemList">
                <div class="row align-items-end item-row mb-3">
                    <div class="col-md-5">
                        <label class="form-label">Pilih Barang</label>
                        <select name="items[0][barang_id]" class="form-select barang-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                                    {{ $b->nama_barang }} (stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="items[0][jumlah]" class="form-control jumlah-input" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control subtotal" readonly value="Rp0">
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-danger remove-item mt-4" disabled>❌</button>
                    </div>
                </div>
            </div>

            <div class="text-end mb-3">
                <button type="button" id="addItem" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Barang
                </button>
            </div>

            <hr>
            <div class="text-end fw-bold">
                <h5>Total Harga: <span id="totalHarga" class="text-success">Rp0</span></h5>
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = 1;

    function formatRupiah(angka) {
        return 'Rp' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(function(row) {
            const barangSelect = row.querySelector('.barang-select');
            const jumlahInput = row.querySelector('.jumlah-input');
            const subtotalInput = row.querySelector('.subtotal');

            const harga = parseInt(barangSelect.selectedOptions[0]?.dataset.harga || 0);
            const jumlah = parseInt(jumlahInput.value || 0);
            const subtotal = harga * jumlah;

            subtotalInput.value = formatRupiah(subtotal);
            total += subtotal;
        });

        document.getElementById('totalHarga').innerText = formatRupiah(total);
    }

    // Tambah baris baru
    document.getElementById('addItem').addEventListener('click', function() {
        const itemList = document.getElementById('itemList');
        const newItem = document.createElement('div');
        newItem.classList.add('row', 'align-items-end', 'item-row', 'mb-3');
        newItem.innerHTML = `
            <div class="col-md-5">
                <select name="items[${itemIndex}][barang_id]" class="form-select barang-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                            {{ $b->nama_barang }} (stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="items[${itemIndex}][jumlah]" class="form-control jumlah-input" min="1" required>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control subtotal" readonly value="Rp0">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-danger remove-item">❌</button>
            </div>
        `;
        itemList.appendChild(newItem);
        itemIndex++;
        updateRemoveButtons();
    });

    // Hapus baris
    document.getElementById('itemList').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
            updateRemoveButtons();
            hitungTotal();
        }
    });

    // Update subtotal & total otomatis
    document.getElementById('itemList').addEventListener('input', function(e) {
        if (e.target.classList.contains('jumlah-input') || e.target.classList.contains('barang-select')) {
            hitungTotal();
        }
    });

    function updateRemoveButtons() {
        const buttons = document.querySelectorAll('.remove-item');
        buttons.forEach((btn) => btn.disabled = (buttons.length === 1));
    }
});
</script>
@endsection
