<!DOCTYPE html>
<html>
<head>
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
        }
        .struk {
            width: 280px;
            margin: auto;
            border: 1px solid #000;
            padding: 10px;
        }
        .center {
            text-align: center;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        table {
            width: 100%;
        }
        td {
            vertical-align: top;
        }
        .right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="center">
            <div class="bold">FRESHCYCLE LAUNDRY</div>
            JL. CEMANI, SURAKARTA
        </div>

        <div class="line"></div>

        <table>
            <tr>
                <td>{{ $transaksi->tgl_transaksi?->format('Y-m-d') ?? '-' }}</td>
                <td class="right">#TRX{{ $transaksi->id_transaksi }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>Nama:</strong> {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</td>
            </tr>
        </table>

        <div class="line"></div>

        <table>
            <tr>
                <td>{{ strtoupper($transaksi->layanan->nama_layanan ?? '-') }}</td>
                <td class="right">{{ $transaksi->berat }} x</td>
                <td class="right">Rp{{ number_format($transaksi->harga_layanan, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="line"></div>

        <table>
            <tr>
                <td class="bold">TOTAL</td>
                <td colspan="2" class="right bold">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>BAYAR</td>
                <td colspan="2" class="right">Rp{{ number_format($transaksi->bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>KEMBALIAN</td>
                <td colspan="2" class="right">Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>STATUS</td>
                <td colspan="2" class="right">{{ strtoupper($transaksi->status ?? 'PROSES') }}</td>
            </tr>
        </table>

        <div class="line"></div>

        <div class="center">
            TERIMA KASIH SUDAH MENGGUNAKAN <br>
            LAYANAN LAUNDRY KAMI <br><br>
            Hitung dan periksa laundry Anda,<br>
            pengaduan setelah meninggalkan outlet,<br>
            tidak kami layani.
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
