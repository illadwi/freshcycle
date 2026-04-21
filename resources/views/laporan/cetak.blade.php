<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan PDF</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <h2>LAPORAN TRANSAKSI FRESHCYCLE</h2>

    <p><strong>Periode:</strong>
    {{ $from ? \Carbon\Carbon::parse($from)->translatedFormat('d F Y') : '-' }}
    s/d
    {{ $until ? \Carbon\Carbon::parse($until)->translatedFormat('d F Y') : '-' }}
</p>


    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Harga</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
                <th>Status</th>
                <th>Selesai</th>
            </tr>
        </thead>
        <tbody>
            @php
                $omset = 0;
                $totalBerat = 0;
                $totalTransaksi = 0;
            @endphp

            @foreach($transaksis as $t)
                @php
                    $omset += $t->total;
                    $totalBerat += $t->berat;
                    $totalTransaksi++;
                @endphp
                <tr>
                    <td>{{ $t->tgl_transaksi->format('Y-m-d') }}</td>
                    <td>{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $t->layanan->nama_layanan ?? '-' }}</td>
                    <td>Rp{{ number_format($t->harga_layanan, 0, ',', '.') }}</td>
                    <td>{{ $t->berat }} kg</td>
                    <td>Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($t->bayar, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($t->kembalian, 0, ',', '.') }}</td>
                    <td>{{ $t->status }}</td>
                    <td>{{ $t->tgl_selesai->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total Transaksi:</strong> {{ $totalTransaksi }} transaksi</p>
    <p><strong>Total Berat:</strong> {{ $totalBerat }} kg</p>
    <p><strong>Total Omset:</strong> Rp{{ number_format($omset, 0, ',', '.') }}</p>

    <script>
        window.print();
    </script>
</body>
</html>
