<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan PDF</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: center; }
        th { background-color: #ddd; }
        h2 { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h3><strong>KEUSMART</strong></h3>
    <h4>Laporan Pemasukan dan Pengeluaran </h4>


    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tgl</th>
                <th>Keterangan</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($transactions as $t)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                <td class="text-start">{{ $t->keterangan }}</td>
                <td class="text-end">{{ $t->jenis == 'pemasukan' ? 'Rp' . number_format($t->jumlah, 0, ',', '.') : '-' }}</td>
                <td class="text-end">{{ $t->jenis == 'pengeluaran' ? 'Rp' . number_format($t->jumlah, 0, ',', '.') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end"><strong>Total</strong></td>
                <td class="text-end"><strong>Rp{{ number_format($total_pemasukan, 0, ',', '.') }}</strong></td>
                <td class="text-end"><strong>Rp{{ number_format($total_pengeluaran, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="3" class="text-end"><strong>Saldo Akhir</strong></td>
                <td colspan="2" class="text-end"><strong>Rp{{ number_format($saldo_akhir, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>


