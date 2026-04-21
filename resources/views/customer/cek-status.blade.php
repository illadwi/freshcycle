<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cek Status Laundry - FreshCycle</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        freshblue: '#7EACB5',
                        softtext: '#6B7280',
                        bordergray: '#E5E7EB',
                        proses: '#ef4444',
                        selesai: '#3b82f6',
                        diambil: '#10b981'
                    }
                }
            }
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-gray-800">
    <!-- Header -->
    <header class="bg-white shadow-sm fixed w-full top-0 z-10">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-freshblue">
                FreshCycle
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <main class="bg-[#f3f7fa] min-h-screen flex items-center pt-32 pb-16">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-12">
            <!-- Form Section -->
            <div class="max-w-xl w-full">
                <h1 class="text-3xl md:text-4xl font-extrabold leading-tight text-center md:text-left">
                    Cek Status <span class="text-freshblue">Laundry Anda</span>
                </h1>
                <p class="mt-4 text-gray-600 text-sm text-center md:text-left">
                    Masukkan nomor transaksi Anda untuk melihat status laundry.
                </p>

                {{-- Form Pencarian --}}
                <form method="POST" action="{{ route('cek-status.cari') }}" class="mt-8 flex flex-col sm:flex-row items-center gap-4">
                    @csrf
                    <input type="text" name="no_transaksi" value="{{ old('no_transaksi') }}"
                        class="flex-1 border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-freshblue"
                        placeholder="Contoh: TRX1" required>
                    <button type="submit" class="bg-freshblue text-white px-5 py-2 rounded-md text-sm hover:opacity-90 transition">
                        Cari Kode
                    </button>
                </form>

                @if(session('error'))
                    <div class="mt-6 p-3 bg-red-100 text-red-700 rounded text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Hasil Pencarian --}}
                @isset($transaksi)
                    <div class="mt-8 bg-white border border-bordergray rounded p-6 shadow">
                        <h2 class="text-xl font-bold mb-4 text-freshblue">Detail Transaksi</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Kode Transaksi</span>
                                <span>#TRX{{ $transaksi->id_transaksi }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Nama Pelanggan</span>
                                <span>{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2 border-b pb-2">
                                <span class="text-softtext font-semibold">Tanggal Transaksi</span>
                                <span class="text-right">{{ $transaksi->tgl_transaksi?->format('Y-m-d') ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Tanggal Selesai</span>
                                <span>{{ $transaksi->tgl_selesai?->format('Y-m-d') ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Layanan</span>
                                <span>{{ $transaksi->layanan->nama_layanan ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Berat</span>
                                <span>{{ $transaksi->berat }} Kg</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Total Harga</span>
                                <span>Rp{{ number_format($transaksi->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Bayar</span>
                                <span>Rp{{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Kembalian</span>
                                <span>Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-softtext font-semibold">Status</span>
                                <span>
                                    @if($transaksi->status == 'Proses')
                                        <span class="text-proses font-bold">Proses</span>
                                    @elseif($transaksi->status == 'Selesai')
                                        <span class="text-selesai font-bold">Selesai</span>
                                    @elseif($transaksi->status == 'Diambil')
                                        <span class="text-diambil font-bold">Sudah Diambil</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endisset
            </div>

            <!-- Image -->
            <div>
                <img src="{{ asset('images/logo-freshcycle.jpg') }}"
                     alt="Logo FreshCycle"
                     class="w-[300px] h-[250px] object-contain rounded-md shadow-md" />
            </div>
        </div>
    </main>
</body>
</html>
