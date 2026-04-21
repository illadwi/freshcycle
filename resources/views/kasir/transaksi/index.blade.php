<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Transaksi - FreshCycle</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            freshblue: '#7EACB5',
            sidebar: '#FFFFFF',
            lightgray: '#F9FAFB',
            softtext: '#6B7280',
            bordergray: '#E5E7EB'
          }
        }
      }
    };
  </script>
  <link href="https://unpkg.com/@tabler/icons@latest/iconfont/tabler-icons.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-lightgray flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-sidebar text-gray-800 border-r border-bordergray flex flex-col justify-between px-6 py-8 min-h-screen">
    <div>
      <h1 class="text-2xl font-bold mb-10 text-freshblue">FreshCycle</h1>
      <nav class="space-y-2 text-sm font-medium">
        <a href="/kasir/dashboard" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/dashboard') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18"/>
          </svg>
          Dashboard
        </a>
        <a href="/kasir/transaksi" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/transaksi') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
          Transaksi
        </a>
        <a href="/kasir/pelanggan" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/pelanggan') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12c2.761 0 5-2.239 5-5s-2.239-5-5-5-5 2.239-5 5 2.239 5 5 5zm0 2c-3.866 0-7 3.134-7 7h2c0-2.761 2.239-5 5-5s5 2.239 5 5h2c0-3.866-3.134-7-7-7z"/>
          </svg>
          Pelanggan
        </a>

        <a href="/kasir/layanan" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/layanan') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 6h18M3 14h18M3 18h18" />
          </svg>
          Layanan
        </a>
      </nav>
    </div>
    <button onclick="logoutConfirm()" class="text-sm text-red-600 hover:text-red-800 mt-8">Logout</button>
    <form id="logoutForm" method="POST" action="{{ url('/logout') }}" style="display: none;">
      @csrf
    </form>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-10 space-y-8">
    <div class="max-w-7xl mx-auto">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Input Transaksi</h2>
        <span class="text-softtext text-sm" id="today"></span>
      </div>

      @if(session('success'))
      <div class="bg-freshblue text-white px-4 py-2 rounded shadow mb-6">
        {{ session('success') }}
      </div>
      @endif

      <form action="{{ route('kasir.transaksi.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow space-y-6 max-w-7xl mx-auto">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi</label>
            <input type="date" name="tgl_transaksi" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pelanggan</label>
            <select name="id_pelanggan" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" required>
              <option value="">-- Pilih Pelanggan --</option>
              @foreach($pelanggans as $p)
              <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Layanan</label>
            <select name="id_layanan" id="layanan" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" required onchange="updateHarga()">
              <option value="">-- Pilih Layanan --</option>
              @foreach($layanans as $l)
              <option value="{{ $l->id_layanan }}" data-harga="{{ $l->harga_layanan }}">{{ $l->nama_layanan }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga per Kg</label>
            <input type="number" name="harga_layanan" id="harga" class="w-full border border-bordergray rounded px-3 py-2 bg-gray-100" readonly>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Berat (Kg)</label>
            <input type="number" name="berat" id="berat" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" oninput="hitungTotal()" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Total Harga</label>
            <input type="number" id="total" class="w-full border border-bordergray rounded px-3 py-2 bg-gray-100" readonly>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bayar</label>
            <input type="number" name="bayar" id="bayar" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" oninput="hitungKembalian()" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kembalian</label>
            <input type="number" name="kembalian" id="kembalian" class="w-full border border-bordergray rounded px-3 py-2 bg-gray-100" readonly>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full border border-bordergray rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue" required>
              <option value="Proses">Proses</option>
              <option value="Selesai">Selesai</option>
              <option value="Diambil">Diambil</option>
            </select>
          </div>
        </div>
        <div class="pt-4">
          <button type="submit" class="w-full md:w-auto bg-freshblue text-white px-6 py-3 rounded font-semibold hover:bg-opacity-90 transition">
            Simpan Transaksi
          </button>
        </div>
      </form>

      <div class="bg-white p-8 rounded-xl shadow mt-10 overflow-x-auto max-h-[600px]">
        <h3 class="text-xl font-semibold text-gray-800 mb-6">Riwayat Transaksi</h3>
        <table class="min-w-full text-sm border border-bordergray rounded overflow-hidden">
          <thead class="bg-freshblue text-white text-xs uppercase tracking-wide">
            <tr>
              <th class="px-4 py-3 text-left">Tanggal</th>
              <th class="px-4 py-3 text-left">Pelanggan</th>
              <th class="px-4 py-3 text-left">Layanan</th>
              <th class="px-4 py-3 text-right">Berat (Kg)</th>
              <th class="px-4 py-3 text-right">Total</th>
              <th class="px-4 py-3 text-right">Bayar</th>
              <th class="px-4 py-3 text-right">Kembalian</th>
              <th class="px-4 py-3 text-left">Status</th>
              <th class="px-4 py-3 text-left">Selesai</th>
              <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-bordergray">
            @forelse($transaksis as $t)
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-4 py-3">{{ $t->tgl_transaksi?->format('Y-m-d') }}</td>
              <td class="px-4 py-3">{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td>
              <td class="px-4 py-3">{{ $t->layanan->nama_layanan ?? '-' }}</td>
              <td class="px-4 py-3 text-right">{{ $t->berat }} Kg</td>
              <td class="px-4 py-3 text-right">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
              <td class="px-4 py-3 text-right">Rp{{ number_format($t->bayar, 0, ',', '.') }}</td>
              <td class="px-4 py-3 text-right">Rp{{ number_format($t->kembalian, 0, ',', '.') }}</td>
              <td class="px-4 py-3">
                <form action="{{ route('kasir.transaksi.updateStatus', $t->id_transaksi) }}" method="POST">
                @csrf
                @method('PUT')
                  <select
                  name="status"
                  class="w-32 border border-bordergray rounded px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-freshblue transition"
                  onchange="this.form.submit()">
                    <option value="Proses" {{ $t->status == 'Proses' ? 'selected' : '' }} class="bg-yellow-100 text-yellow-800">Proses</option>
                    <option value="Selesai" {{ $t->status == 'Selesai' ? 'selected' : '' }} class="bg-green-100 text-green-800">Selesai</option>
                    <option value="Diambil" {{ $t->status == 'Diambil' ? 'selected' : '' }} class="bg-blue-100 text-blue-800">Diambil</option>
                  </select>
                </form>
              </td>

              <td class="px-4 py-3">{{ $t->tgl_selesai?->format('Y-m-d') }}</td>
              <td class="px-4 py-3 text-center">
    <a href="{{ url('/struk/' . $t->id_transaksi) }}" target="_blank"
       class="inline-flex items-center px-3 py-1 text-xs font-medium rounded bg-freshblue text-white hover:bg-opacity-90 transition">
        Struk
    </a>
</td>

            </tr>
            @empty
            <tr>
              <td colspan="9" class="text-center text-gray-500 px-4 py-6">Belum ada transaksi.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    function updateHarga() {
      const select = document.getElementById('layanan');
      const harga = select.options[select.selectedIndex]?.dataset?.harga || 0;
      document.getElementById('harga').value = harga;
      hitungTotal();
    }
    function hitungTotal() {
      const harga = parseFloat(document.getElementById('harga').value) || 0;
      const berat = parseFloat(document.getElementById('berat').value) || 0;
      document.getElementById('total').value = harga * berat;
      hitungKembalian();
    }
    function hitungKembalian() {
      const total = parseFloat(document.getElementById('total').value) || 0;
      const bayar = parseFloat(document.getElementById('bayar').value) || 0;
      const kembalian = bayar - total;
      document.getElementById('kembalian').value = kembalian > 0 ? kembalian : 0;
    }
    function logoutConfirm() {
    Swal.fire({
      title: 'Konfirmasi Logout',
      text: 'Apakah Anda yakin ingin logout?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#7EACB5',     // warna freshblue
      cancelButtonColor: '#6B7280',      // soft gray
      confirmButtonText: 'Ya',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('logoutForm').submit();
      }
    });
  }
  </script>

</body>
</html>
